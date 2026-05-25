<?php
namespace App\Http\Controllers;
use App\Models\{Student, Section, Grade, Absence, Activity, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller {

    public function dashboard() {
        $stats = [
            'total_students'   => Student::count(),
            'active_students'  => Student::where('status', 'active')->count(),
            'total_sections'   => Section::count(),
            'total_activities' => Activity::count(),
        ];
        $sections        = Section::withCount('students')->get();
        $recent_students = Student::with('section')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'sections', 'recent_students'));
    }

    public function students(Request $request) {
        $query = Student::with('section');
        if ($request->section) $query->where('section_id', $request->section);
        if ($request->search) {
            $s = $request->search;
            $query->where(fn($q) =>
                $q->where('first_name', 'like', "%$s%")
                  ->orWhere('last_name', 'like', "%$s%")
                  ->orWhere('student_code', 'like', "%$s%")
            );
        }
        $students = $query->paginate(15);
        $sections = Section::all();
        return view('admin.students.index', compact('students', 'sections'));
    }

    public function createStudent() {
        $sections = Section::all();
        return view('admin.students.create', compact('sections'));
    }

    public function storeStudent(Request $request) {
        $v = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'section_id' => 'required|exists:sections,id',
            'birth_date' => 'nullable|date',
            'gender'     => 'required|in:male,female',
            'phone'      => 'nullable|string',
            'cin'        => 'nullable|string',
            'address'    => 'nullable|string',
        ]);
        $user = User::create([
            'name'     => $v['first_name'] . ' ' . $v['last_name'],
            'email'    => $v['email'],
            'password' => Hash::make('student123'),
            'role'     => 'student',
        ]);
        $code = 'STD-' . date('Y') . '-' . str_pad(Student::count() + 1, 4, '0', STR_PAD_LEFT);
        Student::create([...$v, 'user_id' => $user->id, 'student_code' => $code]);
        return redirect()->route('admin.students')->with('success', 'تم إضافة الطالب!');
    }

    public function editStudent(Student $student) {
        $sections = Section::all();
        return view('admin.students.edit', compact('student', 'sections'));
    }

    public function updateStudent(Request $request, Student $student) {
        $v = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'section_id' => 'required|exists:sections,id',
            'birth_date' => 'nullable|date',
            'gender'     => 'required|in:male,female',
            'phone'      => 'nullable|string',
            'cin'        => 'nullable|string',
            'address'    => 'nullable|string',
            'status'     => 'required|in:active,inactive,graduated',
        ]);
        $student->update($v);
        return redirect()->route('admin.students')->with('success', 'تم التحديث!');
    }

    public function deleteStudent(Student $student) {
        $student->user()->delete();
        return redirect()->route('admin.students')->with('success', 'تم الحذف!');
    }

    public function grades(Student $student) {
        $grades = $student->grades()->orderBy('semester')->get();
        return view('admin.grades', compact('student', 'grades'));
    }

    public function storeGrade(Request $request, Student $student) {
        $student->grades()->create($request->validate([
            'subject'  => 'required|string',
            'grade'    => 'required|numeric|min:0|max:20',
            'semester' => 'required|string',
            'year'     => 'required|string',
            'notes'    => 'nullable|string',
        ]));
        return back()->with('success', 'تم إضافة النقطة!');
    }

    public function deleteGrade(Grade $grade) {
        $grade->delete();
        return back()->with('success', 'تم الحذف!');
    }

    public function absences(Student $student) {
        $absences = $student->absences()->orderByDesc('date')->get();
        return view('admin.absences', compact('student', 'absences'));
    }

    public function storeAbsence(Request $request, Student $student) {
        $student->absences()->create($request->validate([
            'date'    => 'required|date',
            'subject' => 'nullable|string',
            'type'    => 'required|in:justified,unjustified',
            'reason'  => 'nullable|string',
        ]));
        return back()->with('success', 'تم تسجيل الغياب!');
    }

    public function activities() {
        $activities = Activity::with('section')->latest()->paginate(10);
        $sections   = Section::all();
        return view('admin.activities', compact('activities', 'sections'));
    }

    public function storeActivity(Request $request) {
        Activity::create($request->validate([
            'title'       => 'required|string',
            'description' => 'nullable|string',
            'date'        => 'required|date',
            'location'    => 'nullable|string',
            'section_id'  => 'nullable|exists:sections,id',
        ]));
        return back()->with('success', 'تم إضافة النشاط!');
    }

    public function statistics() {
        $sections = Section::withCount([
            'students',
            'students as active_students_count' => fn($q) => $q->where('status', 'active'),
        ])->get();
        return view('admin.statistics', compact('sections'));
    }
}