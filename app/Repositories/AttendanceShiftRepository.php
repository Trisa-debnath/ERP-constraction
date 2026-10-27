<?php

namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\AttendanceShift;
use Illuminate\Database\Eloquent\Builder;

class AttendanceShiftRepository extends Repository
{
    public static function model()
    {
        return AttendanceShift::class;
    }

    public static function queryWithRelations(): Builder
    {
        return self::query()->withCount('attendanceRecords');
    }
}
