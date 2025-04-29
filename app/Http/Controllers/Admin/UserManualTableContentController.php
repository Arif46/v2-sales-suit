<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Carbon\Carbon;
use App\Models\UserManualContent;
use App\Models\UserManualChapter;
use Illuminate\Support\Facades\Validator;

class UserManualTableContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        // Capture the search parameters
        $chapterId = $request->get('chapter_id');
        $subChapterId = $request->get('sub_chapter_id');
        $name = $request->get('name');

        // Start the query for UserManualContent
        $query = UserManualChapter::query();

    
        // Apply chapter_id filter
        if ($chapterId) {
            $query->where('chapter_id', $chapterId);
        }

         // Apply sub_chapter_id filter
        if ($subChapterId) {
            $query->where('id', $subChapterId);
        }

        // name search filter
        if ($name) {
            $query->where('name', 'LIKE', '%' . $name . '%');
        }


        // Paginate the results (adjust pagination as needed)
        $chapters = $query->paginate(30);
   
        $chapters->getCollection()->transform(function ($chapter) {
            if ($chapter->chapter_id > 0) {
                $parentChapter = UserManualChapter::find($chapter->chapter_id);
                $chapter->parent_name = $parentChapter ? $parentChapter->name : 'Parent';
            } else {
                $chapter->parent_name = 'Parent';
            }
            return $chapter;
        });

        $chapterList = UserManualChapter::where('chapter_id', '0')->get();
    
        return view('admin.user_manual.table_contents.index', compact('chapters', 'chapterList'));
    }
    

    public function create()
    {
        $chapters = UserManualChapter::where('chapter_id', '0')->get();
        return view('admin.user_manual.table_contents.add', compact('chapters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'chapter_id' => 'required',
            'name' => 'required'
        ]);

        // UserManualChapter::create($request->all());
        $admin = auth_user('admin');

        $userManualContent = new UserManualChapter();

        $userManualContent->chapter_id  = $request->chapter_id;
        $userManualContent->name        = $request->name;
        $userManualContent->added_by    = $admin->id;
        $userManualContent->created_at  = Carbon::now();

        $userManualContent->save();

        return redirect()->route('admin.table_content.table_content_list')->with('success', 'Content created successfully.');
    }

    public function edit($id)
    {
        $tableContent = UserManualChapter::where('id', $id)->first();

        $chapters = UserManualChapter::get();

        return view('admin.user_manual.table_contents.edit', compact('chapters', 'tableContent'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'chapter_id'    => 'required',
            'name'          => 'required'
        ]);

        $userManualContent = UserManualChapter::find($id);

        if (!$userManualContent) {
            return redirect()->route('admin.table_content.table_content_list')->with('error', 'Content not found.');
        }

        // update the content
        $userManualContent->chapter_id  = $request->chapter_id;
        $userManualContent->name        = $request->name;
        $userManualContent->updated_by  = auth_user('admin')->id;
        $userManualContent->updated_at  = Carbon::now();

        $userManualContent->save();

         
        return redirect()->route('admin.table_content.table_content_list')->with('success', 'Content update successfully.');
    }

    public function destroy($id)
    {
        $userManualContent = UserManualChapter::find($id);

        if (!$userManualContent) {
            return redirect()->route('admin.table_content.index')->with('error', 'Content not found.');
        }

        // delete the content
        $userManualContent->delete();

        return redirect()->route('admin.table_content.table_content_list')->with('success', 'Content deleted successfully.');
    }

    public function toggleStatus(Request $request) 
    {
        $request->validate([
            'id' => 'required|exists:user_manual_chapters,id',
            'status' => 'required|in:0,1'
        ]);       

        $chapter = UserManualChapter::find($request->id);

        $chapter->status = $request->status;
        
        $chapter->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.'
        ]);

    }

}
