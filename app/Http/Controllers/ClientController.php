<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Major;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    function home()
    {
        $majors = Major::get();
        $doctors = Doctor::with('major')->get();


        return view('client.pages.home', compact('majors', 'doctors'));
    }
    function majors()
    {
        $majors = Major::get();
        $doctors = Doctor::with('major')->get();

        return view('client.pages.majors', compact('doctors', 'majors'));
    }

    public function doctors(Request $request)
    {
        $doctors = Doctor::with('major');

        if ($request->has('slug')) {
            $major = Major::where("slug", $request->slug)->firstOrFail();
            $doctors->where('major_id', $major->id);
        }

        $doctors = $doctors->paginate(4)->withQueryString();

        // سحب الـ majors أيضاً لتعرضهم في الفلتر لو حبيت
        $majors = Major::all();

        return view('client.pages.doctors', compact('doctors', 'majors'));
    }

    public function bookAppointment(Doctor $doctor)
    {


        return view('client.pages.book_appointment', compact('doctor'));
    }
    function contacts()
    {
        return view('client.pages.contacts');
    }
}
