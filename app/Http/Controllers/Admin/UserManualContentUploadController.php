<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use App\Models\UserManualContent;
use App\Models\UserManualChapter;
use Illuminate\Support\Facades\Validator;

class UserManualContentUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $contents = UserManualContent::with('chapter')->paginate(10); // Change 10 as needed


        $contents->getCollection()->transform(function ($content) {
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
        
        
        return view('admin.user_manual.content_upload.index', compact('contents'));
    }

    public function create()
    {
        $chapters = UserManualChapter::where('chapter_id', '0')->get();
        return view('admin.user_manual.content_upload.add', compact('chapters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required',
            'sub_chapter_id' => 'nullable',
            'content' => 'required',
            'remarks' => 'nullable',
        ]);

        $admin=auth_user('admin');

        $userManualContent = new UserManualContent();

        $userManualContent->chapter_id      = $request->chapter_id;
        $userManualContent->sub_chapter_id  = $request->sub_chapter_id;
        $userManualContent->content         = $request->content;
        $userManualContent->added_by        = $admin->id;
        $userManualContent->created_at      = Carbon::now();

        $userManualContent->save();

        return redirect()->route('admin.content_upload.content_upload_list')->with('success', 'Content created successfully.');
    }

    public function edit(UserManualContent $userManualContent)
    {
        $chapters = UserManualChapter::all();
        return view('admin.user_manual.content_upload.edit', compact('userManualContent', 'chapters'));
    }

    public function update(Request $request, UserManualContent $userManualContent)
    {
        $request->validate([
            'chapter_id' => 'required',
            'content' => 'required',
            'remarks' => 'nullable',
        ]);

        $userManualContent->chapter_id      = $request->chapter_id;
        $userManualContent->sub_chapter_id  = $request->sub_chapter_id;
        $userManualContent->content         = $request->content;
        $userManualContent->updated_at      = Carbon::now();
        $userManualContent->updated_by      = auth_user('admin')->id;

        $userManualContent->save();

        return redirect()->route('admin.user_manual.content_upload.index')->with('success', 'Content updated successfully.');
    }

    public function destroy(UserManualContent $userManualContent)
    {
        $userManualContent->delete();
        return redirect()->route('admin.user_manual.content_upload.index')->with('success', 'Content deleted successfully.');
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

            return response()->json([
                'success' => true,
                'message' => 'Sub-chapters retrieved successfully',
                'data' => $subChapters
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get sub-chapters: ' . $e->getMessage()
            ], 500);
        }
    }


}
