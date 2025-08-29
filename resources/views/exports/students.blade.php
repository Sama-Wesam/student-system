{{-- resources/views/exports/students.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <title>كشف الطلاب</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: rtl;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>كشف الطلاب</h1>
        <p>تاريخ التصدير: {{ now()->format('Y-m-d') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>الاسم</th>
                <th>رقم الهوية</th>
                <th>المرحلة</th>
                <th>الصف</th>
                <th>رقم الجوال</th>
                <th>رقم الواتساب</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr>
                <td>{{ $student->name }}</td>
                <td>{{ $student->identity_number }}</td>
                <td>{{ $student->grade }}</td>
                <td>{{ $student->class }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->whatsapp }}</td>
                <td>
                    @if($student->status == 'active')
                        نشط
                    @elseif($student->status == 'transferred')
                        منقول
                    @else
                        متخرج
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>