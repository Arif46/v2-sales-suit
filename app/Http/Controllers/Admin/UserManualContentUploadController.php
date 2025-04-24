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

class UserManualContentUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $contents = UserManualContent::with('chapter')->paginate(50); // Change 10 as needed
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
            'chapter_id' => 'required|exists:user_manual_chapters,id',
            'content' => 'required',
            'remarks' => 'nullable',
        ]);

        // UserManualContent::create($request->all());
        $userManualContent = new UserManualContent();
        $userManualContent->manual_chapter_id = $request->chapter_id;
        $userManualContent->content = $request->content;
        // $userManualContent->created_by = Auth::id();
        // $userManualContent->created_at = Carbon::now();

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
            'manual_chapter_id' => 'required|exists:user_manual_chapters,id',
            'content' => 'required',
            'remarks' => 'nullable',
        ]);

        $userManualContent->update($request->all());

        return redirect()->route('admin.user_manual.content_upload.index')->with('success', 'Content updated successfully.');
    }

    public function destroy(UserManualContent $userManualContent)
    {
        $userManualContent->delete();
        return redirect()->route('admin.user_manual.content_upload.index')->with('success', 'Content deleted successfully.');
    }

    // Add new chapter
    public function addChapter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:user_manual_chapters,name'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $chapter = UserManualChapter::create([
                'chapter_id' => '0', // 0 indicates it's a main chapter
                'name' => $request->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Chapter added successfully',
                'data' => $chapter
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add chapter: ' . $e->getMessage()
            ], 500);
        }
    }

     // Add new sub-chapter
     public function addSubChapter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'chapter_id' => 'required|exists:user_manual_chapters,id',
            'name' => 'required|string|max:255|unique:user_manual_chapters,name'
        ]);
 
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }
 
        try 
        {
            // Generate a unique chapter_id for sub-chapter
            $parentChapter = UserManualChapter::find($request->chapter_id);
            $chapterId = $parentChapter->id . '-' . time();

            $subChapter = UserManualChapter::create([
                'chapter_id' => $chapterId,
                'name' => $request->name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Sub-chapter added successfully',
                'data' => $subChapter
            ]);
        } catch (\Exception $e) {
              return response()->json([
                  'success' => false,
                  'message' => 'Failed to add sub-chapter: ' . $e->getMessage()
              ], 500);
          }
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
