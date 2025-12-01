<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name','email','mobile','gender',
        'sub1','sub2','sub3','sub4','sub5',
        'total','percentage','result','grade'
    ];

    // optional: compute total/percentage on get
    public function computeResults()
    {
        $marks = [
            $this->sub1, $this->sub2, $this->sub3, $this->sub4, $this->sub5
        ];
        $total = array_sum($marks);
        $percentage = ($total / (5 * 100)) * 100; // if each subject max 100
        $result = $percentage >= 33 ? 'Pass' : 'Fail';
        $grade = $this->calculateGrade($percentage);

        return compact('total','percentage','result','grade');
    }

    protected function calculateGrade($percentage)
    {
        if($percentage >= 75) return 'A';
        if($percentage >= 60) return 'B';
        if($percentage >= 50) return 'C';
        if($percentage >= 33) return 'D';
        return 'F';
    }
}
