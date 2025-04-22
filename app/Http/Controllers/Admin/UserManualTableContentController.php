<?php

namespace App\Http\Controllers\Admin;

use App\Exports\InvoicePdf;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use Session;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Models\UserManualContent;
use App\Models\UserManualChapter;
use Illuminate\Support\Facades\Validator;

class UserManualTableContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $chapters = UserManualChapter::get();

        $chapters->map(function ($chapter) {
            if ($chapter->chapter_id > 0) {
                $parentChapter = UserManualChapter::where('id', $chapter->chapter_id)->first();
                $chapter->parent_name = $parentChapter ? $parentChapter->name : 'Parent';
            } else {
                $chapter->parent_name = 'Parent';
            }
        });

        // return $chapters;

        return view('admin.user_manual.table_contents.index', compact('chapters'));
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

        UserManualChapter::create($request->all());

        return redirect()->route('admin.table_content.table_content_list')->with('success', 'Content created successfully.');
    }

    public function edit($id)
    {
        $tableContent = UserManualChapter::where('id', $id)->first();

        $chapters = UserManualChapter::get();

        // return $tableContent;
        return view('admin.user_manual.table_contents.edit', compact('chapters', 'tableContent'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'chapter_id' => 'required',
            'name' => 'required'
        ]);

        $userManualContent = UserManualChapter::find($id);

        if (!$userManualContent) {
            return redirect()->route('admin.table_content.table_content_list')->with('error', 'Content not found.');
        }

        // update the content
        $userManualContent->chapter_id = $request->chapter_id;
        $userManualContent->name = $request->name;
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
