<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TimetableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('timetables')->insert([
            ['day'=>'MON','time_slot'=>'9:25-10:05','subject'=>'English'],
            ['day'=>'MON','time_slot'=>'10:05-10:45','subject'=>'Social Science'],
            ['day'=>'MON','time_slot'=>'11:10-11:50','subject'=>'Math'],
            ['day'=>'MON','time_slot'=>'11:50-12:30','subject'=>'Hindi'],
            ['day'=>'MON','time_slot'=>'1:10-1:50','subject'=>'Malyalam'],
            ['day'=>'MON','time_slot'=>'1:50-2:30','subject'=>'Karatey'],
            ['day'=>'MON','time_slot'=>'2:35-3:15','subject'=>'General Science'],
            ['day'=>'TUE','time_slot'=>'9:25-10:05','subject'=>'English'],
            ['day'=>'TUE','time_slot'=>'10:05-10:45','subject'=>'Physical Training'],
            ['day'=>'TUE','time_slot'=>'11:10-11:50','subject'=>'Mathematics'],
            ['day'=>'TUE','time_slot'=>'11:50-12:30','subject'=>'Drawing'],
            ['day'=>'TUE','time_slot'=>'1:10-1:50','subject'=>'Social Science'],
            ['day'=>'TUE','time_slot'=>'1:50-2:30','subject'=>'PS/GK'],
            ['day'=>'TUE','time_slot'=>'2:35-3:15','subject'=>'General Science'],
            ['day'=>'WED','time_slot'=>'9:25-10:05','subject'=>'Grammar'],
            ['day'=>'WED','time_slot'=>'10:05-10:45','subject'=>'Music'],
            ['day'=>'WED','time_slot'=>'11:10-11:50','subject'=>'Mathematics'],
            ['day'=>'WED','time_slot'=>'11:50-12:30','subject'=>'English'],
            ['day'=>'WED','time_slot'=>'1:10-1:50','subject'=>'Social Science'],
            ['day'=>'WED','time_slot'=>'1:50-2:30','subject'=>'Computer Science'],
            ['day'=>'WED','time_slot'=>'2:35-3:15','subject'=>'Physical Training'],
            ['day'=>'THU','time_slot'=>'9:25-10:05','subject'=>'Yoga'],
            ['day'=>'THU','time_slot'=>'10:05-10:45','subject'=>'Malayalam'],
            ['day'=>'THU','time_slot'=>'11:10-11:50','subject'=>'Social Science'],
            ['day'=>'THU','time_slot'=>'11:50-12:30','subject'=>'Mathematics'],
            ['day'=>'THU','time_slot'=>'1:10-1:50','subject'=>'General Science'],
            ['day'=>'THU','time_slot'=>'1:50-2:30','subject'=>'Hindi'],
            ['day'=>'THU','time_slot'=>'2:35-3:15','subject'=>'English'],
            ['day'=>'FRI','time_slot'=>'9:25-10:05','subject'=>'General Science'],
            ['day'=>'FRI','time_slot'=>'10:05-10:45','subject'=>'Music'],
            ['day'=>'FRI','time_slot'=>'11:10-11:50','subject'=>'Computer Science'],
            ['day'=>'FRI','time_slot'=>'11:50-12:30','subject'=>'Mathematics'],
            ['day'=>'FRI','time_slot'=>'1:10-1:50','subject'=>'Hindi'],
            ['day'=>'FRI','time_slot'=>'1:50-2:30','subject'=>'Malayalam'],
            ['day'=>'FRI','time_slot'=>'2:35-3:15','subject'=>'Creative English'],
        ]);
    }
}
