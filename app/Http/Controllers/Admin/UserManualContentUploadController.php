<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use App\Models\UserManualContent;
use App\Models\UserManualChapter;
use Illuminate\Support\Facades\Validator;
use App\Models\UserManualTag;

class UserManualContentUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        // Capture the search parameters
        $chapterId      = $request->get('chapter_id');
        $subChapterId   = $request->get('sub_chapter_id');
        $name           = $request->get('name');

        // Start the query for UserManualContent
        $query = UserManualContent::query();

        // Apply chapter_id filter
        if ($chapterId) {
            $query->where('chapter_id', $chapterId);
        }

         // Apply sub_chapter_id filter
        if ($subChapterId) {
            $query->where('sub_chapter_id', $subChapterId);
        }
        
        // Paginate the results (adjust pagination as needed)
        $contents = $query->paginate(30);

        // Transform the collection to add chapter and sub-chapter names, created_by and updated_by names
        // This will add chapter_name and sub_chapter_name to each content item 
        $contents->getCollection()->transform(function ($content) {
            if ($content->sub_chapter_id > 0) {
                $subChapter = UserManualChapter::find($content->sub_chapter_id);
                $content->sub_chapter_name = $subChapter ? $subChapter->name : 'Parent';
            } else {
                $content->sub_chapter_name = 'Parent';
            }

            $chapter = UserManualChapter::find($content->chapter_id);
            $content->chapter_name = $chapter ? $chapter->name : '';

            $createdBy = $content->added_by ? \App\Models\Admin::find($content->added_by) : null;
            $updatedBy = $content->updated_by ? \App\Models\Admin::find($content->updated_by) : null;

            $content->created_by_name = $createdBy ? $createdBy->name : '';
            $content->updated_by_name = $updatedBy ? $updatedBy->name : '';

            // tag name
              // Get tags and convert to array of tag names
            $tags = UserManualTag::where('content_id', $content->id)->pluck('tag')->toArray();
            $content->tag_names = $tags;
            $content->tags_string = implode(', ', $tags); // For display purposes

            return $content;
        });

        // return $contents;

        // Now search by chapter name or sub-chapter name in collection
        if ($name) {
            $filtered = $contents->getCollection()->filter(function ($content) use ($name) {
                return stripos($content->chapter_name, $name) !== false 
                    || stripos($content->sub_chapter_name, $name) !== false
                    || in_array(strtolower($name), array_map('strtolower', $content->tag_names));
            });

            // Replace the paginated items with the filtered ones
            $contents->setCollection($filtered->values());
        }

        $chapters = UserManualChapter::where('chapter_id', '0')->get(); // for search dropdown
        
        return view('admin.user_manual.content_upload.index', compact('contents', 'chapters'));
    }

    public function create()
    {
        $chapters = UserManualChapter::where('chapter_id', '0')->get(); // for dropdown
        return view('admin.user_manual.content_upload.add', compact('chapters'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'chapter_id'        => 'required',
            'sub_chapter_id'    => 'nullable',
            'content'           => 'required|string|min:20',
            'remarks'           => 'nullable',
        ]);


        // Decode tags if provided (expects JSON array like: [{"value":"tag1"},{"value":"tag2"}])
        $tags = [];
        if ($request->filled('tags')) {
            $decodedTags = json_decode($request->tags, true);
            if (is_array($decodedTags)) {
                foreach ($decodedTags as $item) {
                    if (isset($item['value']) && !empty($item['value'])) {
                        $tags[] = trim($item['value']);
                    }
                }
            }
        }

        $admin=auth_user('admin');

        $conditions = ['chapter_id' => $request->chapter_id];

        if ($request->filled('sub_chapter_id')) {
            $conditions['sub_chapter_id'] = $request->sub_chapter_id;
        } else {
            $conditions['sub_chapter_id'] = null;
        }

        $existingContent = UserManualContent::firstWhere($conditions);

        if ($existingContent) {
            $this->updateManualContent($existingContent, $request->content, $admin->id);

            // Delete old tags and insert new ones if provided
            if (!empty($tags)) {
                UserManualTag::where('content_id', $existingContent->id)->delete();

                foreach ($tags as $tag) {
                    UserManualTag::create([
                        'content_id' => $existingContent->id,
                        'tag'        => $tag,
                    ]);
                }
            } else {
                // If no tags are provided, delete existing tags
                UserManualTag::where('content_id', $existingContent->id)->delete();
            }
            return redirect()->back()->with('success', 'Content Updated successfully.');
            // return redirect()->route('admin.content_upload.content_upload_list')->with('success', 'Content updated successfully.');
        }         

        $newContent = UserManualContent::create([
            'chapter_id'     => $request->chapter_id,
            'sub_chapter_id' => $request->sub_chapter_id,
            'content'        => $request->content,
            'added_by'       => $admin->id,
            'created_at'     => now(),
        ]);

        // Insert tags if available
        if (!empty($tags)) {
            foreach ($tags as $tag) {
                UserManualTag::create([
                    'content_id' => $newContent->id,
                    'tag'        => $tag,
                ]);
            }
        }

        return redirect()->route('admin.content_upload.content_upload_list')->with('success', 'Content created successfully.');
    }

    public function edit($id)
    {
        $userManualContent = UserManualContent::where('id', $id)->first();

        if (!$userManualContent) {
            return redirect()->route('admin.user_manual.content_upload.index')->with('error', 'Content not found.');
        }

        $chapters = UserManualChapter::where('chapter_id', '0')->get(); // for dropdown
        $subChapters = UserManualChapter::where('chapter_id', $userManualContent->chapter_id)->get();   // for sub-chapter dropdown

        $tags = UserManualTag::where('content_id', $userManualContent->id)->get();
        $userManualContent->tags = $tags->pluck('tag')->toArray(); // Convert tags to array for easy access in the view


        // return  $userManualContent->tags;

    
        return view('admin.user_manual.content_upload.edit', compact('userManualContent', 'chapters', 'subChapters'));
    }

    public function update(Request $request, $id)
    {
       
        $request->validate([
            'chapter_id'        => 'required',
            'sub_chapter_id'    => 'nullable',
            'content'           => 'required|string|min:20',
            'remarks'           => 'nullable',
        ]);

         // Decode tags if provided (expects JSON array like: [{"value":"tag1"},{"value":"tag2"}])
         $tags = [];
         if ($request->filled('tags')) {
             $decodedTags = json_decode($request->tags, true);
             if (is_array($decodedTags)) {
                 foreach ($decodedTags as $item) {
                     if (isset($item['value']) && !empty($item['value'])) {
                         $tags[] = trim($item['value']);
                     }
                 }
             }
         }

        $admin  =   auth_user('admin');

        $conditions = ['chapter_id' => $request->chapter_id];

        if ($request->filled('sub_chapter_id')) {
            $conditions['sub_chapter_id'] = $request->sub_chapter_id;
        } else {
            $conditions['sub_chapter_id'] = null;
        }

        $existingContent = UserManualContent::firstWhere($conditions);

        if ($existingContent) {
            $this->updateManualContent($existingContent, $request->content, $admin->id);


            // Delete old tags and insert new ones if provided
            if (!empty($tags)) {
                UserManualTag::where('content_id', $existingContent->id)->delete();

                foreach ($tags as $tag) {
                    UserManualTag::create([
                        'content_id' => $existingContent->id,
                        'tag'        => $tag,
                    ]);
                }
            } else {
                // If no tags are provided, delete existing tags
                UserManualTag::where('content_id', $existingContent->id)->delete();
            }

            return redirect()->route('admin.content_upload.content_upload_list')->with('success', 'Content updated successfully.');
        }

        $newContent =  UserManualContent::create([
            'chapter_id'     => $request->chapter_id,
            'sub_chapter_id' => $request->sub_chapter_id,
            'content'        => $request->content,
            'added_by'       => $admin->id,
            'created_at'     => now(),
        ]);

         // Insert tags if available
         if (!empty($tags)) {
            foreach ($tags as $tag) {
                UserManualTag::create([
                    'content_id' => $newContent->id,
                    'tag'        => $tag,
                ]);
            }
        }

        return redirect()->route('admin.content_upload.content_upload_list')->with('success', 'Content created successfully.');

    }

    public function destroy($id)
    { 
        $userManualContent = UserManualContent::find($id);

        if (!$userManualContent) {
            return redirect()->route('admin.content_upload.content_upload_list')->with('error', 'Content not found.');
        }

        // Delete the content
        $userManualContent->delete();

        return redirect()->route('admin.content_upload.content_upload_list')->with('success', 'Content deleted successfully.');
    }

    public function toggleStatus($id)
    {
        \Log::info('Toggle status called with ID: ' . $id);
       

        $userManualContent = UserManualContent::find($id);
        $userManualContent->status = $userManualContent->status == 1 ? 0 : 1;
        $userManualContent->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.'
        ]);

    }


     // Get sub-chapters for a chapter
    public function getSubChapters(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chapter_id' => 'required|exists:user_manual_chapters,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }
 
        try {
            // Sub-chapters have chapter_id starting with parent chapter's id
            $subChapters = UserManualChapter::where('chapter_id', $request->chapter_id)
                ->get();

            // count the number of sub-chapters
            $subChaptersCount = $subChapters->count();

            // 
            $userManualContent = UserManualContent::where('chapter_id', $request->chapter_id)
                ->where('sub_chapter_id', null)
                ->first();

            if ($userManualContent) {
                $tags = UserManualTag::where('content_id', $userManualContent->id)->get();
            }

            return response()->json([
                'success' => true,
                'message' => 'Sub-chapters retrieved successfully',
                'data' => $subChapters,
                'sub_chapters_count' => $subChaptersCount,
                'user_manual_content' => isset($userManualContent) ? $userManualContent : null,
                'tags' => isset($tags) ? $tags : []
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get sub-chapters: ' . $e->getMessage()
            ], 500);
        }
    }


     // Get sub-chapters for a chapter
    public function getSubChapterContent(Request $request)
    {
        $validator = Validator::make($request->all(), [
        'chapter_id' => 'required',
        'sub_chapter_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $userManualContent = UserManualContent::where('chapter_id', $request->chapter_id)
                ->where('sub_chapter_id', $request->sub_chapter_id)
                ->first();
            
            if ($userManualContent) {
                $tags = UserManualTag::where('content_id', $userManualContent->id)->get();
            }

            return response()->json([
                'success' => true,
                'message' => 'Sub-chapter Content retrieved successfully',
                'user_manual_content' => isset($userManualContent) ? $userManualContent : null,
                'tags' => isset($tags) ? $tags : []
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get sub-chapters: ' . $e->getMessage()
            ], 500);
        }
    }


    private function updateManualContent($contentModel, $content, $adminId)
    {
        $contentModel->content = $content;
        $contentModel->updated_by = $adminId;
        $contentModel->updated_at = Carbon::now();
        $contentModel->save();
    }


}
