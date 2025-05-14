<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use App\Models\UserManualNote;
use App\Models\UserManualChapter;
use Illuminate\Support\Facades\Validator;
use App\Models\UserManualTag;

class UserManualNoteController extends Controller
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

        // Start the query for UserManualNote
        $query = UserManualNote::query();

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

            return $content;
        });

        // return $contents;

        // Now search by chapter name or sub-chapter name in collection
        if ($name) {
            $filtered = $contents->getCollection()->filter(function ($content) use ($name) {
                return stripos($content->chapter_name, $name) !== false 
                    || stripos($content->sub_chapter_name, $name) !== false;
            });

            // Replace the paginated items with the filtered ones
            $contents->setCollection($filtered->values());
        }

        $chapters = UserManualChapter::where('chapter_id', '0')->get(); // for search dropdown
        
        return view('admin.user_manual.notes.index', compact('contents', 'chapters'));
    }

    public function create()
    {
        $chapters = UserManualChapter::where('chapter_id', '0')->get(); // for dropdown
        return view('admin.user_manual.notes.add', compact('chapters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id'        => 'required',
            'sub_chapter_id'    => 'nullable',
            'content'           => 'required',
            'remarks'           => 'nullable',
        ]);

        $admin=auth_user('admin');

        $conditions = ['chapter_id' => $request->chapter_id];

        if ($request->filled('sub_chapter_id')) {
            $conditions['sub_chapter_id'] = $request->sub_chapter_id;
        } else {
            $conditions['sub_chapter_id'] = null;
        }

        $existingContent = UserManualNote::firstWhere($conditions);

        if ($existingContent) {
            $this->updateManualContent($existingContent, $request->content, $admin->id);           

            return redirect()->route('admin.user_manual_note.user_manual_note_list')->with('success', 'Content updated successfully.');
        }         

        $newContent = UserManualNote::create([
            'chapter_id'     => $request->chapter_id,
            'sub_chapter_id' => $request->sub_chapter_id,
            'content'        => $request->content,
            'added_by'       => $admin->id,
            'created_at'     => now(),
        ]);

        return redirect()->route('admin.user_manual_note.user_manual_note_list')->with('success', 'Content created successfully.');
    }

    public function edit($id)
    {
        $userManualContent = UserManualNote::where('id', $id)->first();

        if (!$userManualContent) {
            return redirect()->route('admin.user_manual.notes.index')->with('error', 'Content not found.');
        }

        $chapters = UserManualChapter::where('chapter_id', '0')->get(); // for dropdown
        $subChapters = UserManualChapter::where('chapter_id', $userManualContent->chapter_id)->get();   // for sub-chapter dropdown

        return view('admin.user_manual.notes.edit', compact('userManualContent', 'chapters', 'subChapters'));
    }

    public function update(Request $request, $id)
    {
       
        $request->validate([
            'chapter_id'        => 'required',
            'sub_chapter_id'    => 'nullable',
            'content'           => 'required',
            'remarks'           => 'nullable',
        ]);

        $admin  =   auth_user('admin');

        $conditions = ['chapter_id' => $request->chapter_id];

        if ($request->filled('sub_chapter_id')) {
            $conditions['sub_chapter_id'] = $request->sub_chapter_id;
        } else {
            $conditions['sub_chapter_id'] = null;
        }

        $existingContent = UserManualNote::firstWhere($conditions);

        if ($existingContent) {
            $this->updateManualContent($existingContent, $request->content, $admin->id);
           
            return redirect()->route('admin.user_manual_note.user_manual_note_list')->with('success', 'Content updated successfully.');
        }

        $newContent =  UserManualNote::create([
            'chapter_id'     => $request->chapter_id,
            'sub_chapter_id' => $request->sub_chapter_id,
            'content'        => $request->content,
            'added_by'       => $admin->id,
            'created_at'     => now(),
        ]);        

        return redirect()->route('admin.user_manual_note.user_manual_note_list')->with('success', 'Content created successfully.');

    }

    public function destroy($id)
    { 
        $userManualContent = UserManualNote::find($id);

        if (!$userManualContent) {
            return redirect()->route('admin.user_manual_note.user_manual_note_list')->with('error', 'Content not found.');
        }

        // Delete the content
        $userManualContent->delete();

        return redirect()->route('admin.user_manual_note.user_manual_note_list')->with('success', 'Content deleted successfully.');
    }

    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:user_manual_contents,id',
            'status' => 'required|in:0,1'
        ]);

        $userManualContent = UserManualNote::find($request->id);
        $userManualContent->status = $request->status;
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
            $userManualContent = UserManualNote::where('chapter_id', $request->chapter_id)
                ->where('sub_chapter_id', null)
                ->first();

        
            return response()->json([
                'success' => true,
                'message' => 'Sub-chapters retrieved successfully',
                'data' => $subChapters,
                'sub_chapters_count' => $subChaptersCount,
                'user_manual_content' => isset($userManualContent) ? $userManualContent : null,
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
            $userManualContent = UserManualNote::where('chapter_id', $request->chapter_id)
                ->where('sub_chapter_id', $request->sub_chapter_id)
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Sub-chapter Content retrieved successfully',
                'user_manual_content' => isset($userManualContent) ? $userManualContent : null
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


    public function user_guideline(){

        $chapters = UserManualNote::select('chapter_id', 'sub_chapter_id')->get(); // Change 10 as needed


        $chapters->transform(function ($content) {
            if ($content->sub_chapter_id > 0) {
                $subChapter = UserManualChapter::find($content->sub_chapter_id);
                $content->sub_chapter_name = $subChapter ? $subChapter->name : 'Parent';
            } else {
                $content->sub_chapter_name = 'Parent';
            }

            $chapter = UserManualChapter::find($content->chapter_id);
            $content->chapter_name = $chapter ? $chapter->name : '';
    

            return $content;
        });

        // return  $contents;


        return view('user_guideline', compact('chapters'));
    }


    public function getManualNote(Request $request)
    {
        // return $request->all();

        $chapterId = $request->chapter_id;
        $subChapterId = $request->sub_chapter_id;

        $query = UserManualNote::query();

        $query->where('chapter_id', $chapterId);

        if ($subChapterId != 'null' && $subChapterId != null) {
            $query->where('sub_chapter_id', $subChapterId);
        } else {
            $query->whereNull('sub_chapter_id')->orWhere('sub_chapter_id', 0);
        }

        $contents = $query->get();
        

        if ($contents->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No data found'
            ]);
        }

        $response = [
            'success' => true,
            'data' => [
                'title' => $contents->first()->title ?? 'No Title',
                'contents' => $contents->pluck('content')->toArray()
            ]
        ];

        return response()->json($response);
    }     


}
