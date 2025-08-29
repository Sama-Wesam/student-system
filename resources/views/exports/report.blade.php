<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8" />
<title>Report</title>
<style>
table { width: 100%; border-collapse: collapse; direction: rtl; font-family: Tahoma, Arial; }
th, td { border: 1px solid #444; padding: 6px; font-size: 12px; text-align: right; }
th { background: #eee; }
h2 { text-align: right; }
</style>
</head>
<body>
<h2>{{ $title }}</h2>
<table>
@if (count($rows))
  <tr>
  @foreach(array_keys($rows[0]) as $h)
    <th>{{ $h }}</th>
  @endforeach
  </tr>
  @foreach($rows as $r)
    <tr>
    @foreach($r as $v)
      <td>{{ $v }}</td>
    @endforeach
    </tr>
  @endforeach
@endif
</table>
</body>
</html>
