<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index(){
        $name = "Reginald Ricky";

        $tanggal_lahir = Carbon::create(2006, 6, 10);
        $my_age = $tanggal_lahir->age;
        $hobbies = [ 
            "Berenang","Bermain Bulu Tangkis","Fotografi","Jogging","Video Editing"
        ];

        $tgl_hrs_wisuda = Carbon::create(2028,1,1);
        $hari_ini = Carbon::now();

        $time_to_study_left = $hari_ini->diffInDays($tgl_hrs_wisuda, false);

        $current_semester = 3;

        $semester_info = $current_semester < 3
        ? "Masih Awal, Kejar TAK"
        : "Jangan main-main, kurangi-kurangi main game!";

        $future_goal = "Menjadi salah satu bagian dari video editor terbaik didunia dan menjadi kaya";
    
        return view('pegawai.index', [
            'name' => $name,
            'my_age' => $my_age,
            'hobbies' => $hobbies,
            'tgl_harus_wisuda' => $tgl_hrs_wisuda->format('d-m-Y'),
            'time_to_study_left' => $time_to_study_left,
            'current_semester' => $current_semester,
            'semester_info' => $semester_info,
            'future_goal' => $future_goal
        ]);
    }
}