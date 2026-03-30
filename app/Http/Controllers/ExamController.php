<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ExamController extends Controller
{
    public function loginApi(Request $request)
    {
        // get inputs
        $username = $request->username;
        $password = $request->password;

        // send form data to college api
        $response = Http::withoutVerifying()->asForm()->post('https://quiztoxml.ucas.edu.ps/api/login', [
            'username' => $username,
            'password' => $password,
        ]);

        // convert response to array
        $data = $response->json();

        if (isset($data['success']) && $data['success'] == true) {
            $student = Student::updateOrCreate(
                ['student_id' => $data['data']['user_id']],
                [
                    'name'  => $data['data']['user_ar_name'],
                    'token' => $data['Token']
                ]
            );

            return response()->json([
                'message' => 'Login Success',
                'student' => $student
            ]);
        }

        return response(['message' => 'كلمة المرور او اسم المستخدم خطا'], 400);
    }

    public function getScheduleApi(Request $request)
    {
        // get user inputs
        $userId = $request->user_id;
        $token = $request->token;

        // send post request
        $response = Http::withoutVerifying()->asForm()->post('https://quiztoxml.ucas.edu.ps/api/get-table', [
            'user_id' => $userId,
            'token' => $token,
        ]);

        // get response as array
        $scheduleData = $response->json();

        // check if response contains data array
        if (isset($scheduleData['data']) && is_array($scheduleData['data'])) {

            // delete old schedule to prevent duplicate records
            Schedule::where('student_id', $userId)->delete();

            // loop through courses and save them
            foreach ($scheduleData['data'] as $course) {
                $schedule = new Schedule();
                $schedule->student_id = $userId;
                $schedule->course_details = json_encode($course);
                $schedule->save();
            }

            return response()->json([
                'message' => 'Schedule saved successfully',
                'schedule' => $scheduleData['data']
            ]);
        }


        // if (is_array($scheduleData)) {
        //     Schedule::where('student_id', $userId)->delete();

        //     foreach ($scheduleData as $course) {
        //         $schedule = new Schedule();
        //         $schedule->student_id = $userId;
        //         $schedule->course_details = json_encode($course);
        //         $schedule->save();
        //     }

        //     return response()->json([
        //         'message' => 'Schedule saved successfully',
        //         'schedule' => $scheduleData
        //     ]);
        // }

        return response()->json(['error' => 'Cannot get schedule'], 400);
    }
}