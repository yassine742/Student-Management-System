<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Activity;

class StudentController extends Controller {

    private function getStudent() {
        return Auth::user()->student()->with(['section','grades','absences'])->firstOrFail();
    }

    public function dashboard() {
        $student    = $this->getStudent();
        $activities = Activity::where('section_id', $student->section_id)
            ->orWhereNull('section_id')->latest()->take(5)->get();
        return view('student.dashboard', compact('student', 'activities'));
    }

    public function grades() {
        $student = $this->getStudent();
        $grades  = $student->grades()->orderBy('semester')->orderBy('subject')->get();
        $grouped = $grades->groupBy('semester');
        return view('student.grades', compact('student', 'grades', 'grouped'));
    }

    public function absences() {
        $student  = $this->getStudent();
        $absences = $student->absences()->orderByDesc('date')->get();
        return view('student.absences', compact('student', 'absences'));
    }

    public function activities() {
        $student    = $this->getStudent();
        $activities = Activity::where('section_id', $student->section_id)
            ->orWhereNull('section_id')->orderByDesc('date')->get();
        return view('student.activities', compact('student', 'activities'));
    }
}