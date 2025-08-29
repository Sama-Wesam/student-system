<div class="card p-3">
  <h6 class="mb-3">إرسال إشعارات SMS + تنزيل تقارير</h6>
  @if(session('ok')) <div class="alert alert-success p-2">{{ session('ok') }}</div> @endif

  <div class="row g-2 mb-2">
    <div class="col-md-2">
      <select class="form-select" wire:model="scope">
        <option value="all">للجميع</option>
        <option value="grade">مرحلة</option>
        <option value="section">شعبة</option>
        <option value="student">طالب محدد</option>
      </select>
    </div>

    @if($scope==='grade')
      <div class="col-md-3">
        <select class="form-select" wire:model="grade">
          <option value="">اختر المرحلة</option>
          @foreach($grades as $g)<option value="{{ $g }}">{{ $g }}</option>@endforeach
        </select>
      </div>
    @endif

    @if($scope==='section')
      <div class="col-md-3">
        <select class="form-select" wire:model="section">
          <option value="">اختر الشعبة</option>
          @foreach($sections as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
        </select>
      </div>
    @endif

    @if($scope==='student')
      <div class="col-md-3">
        <input class="form-control" type="number" placeholder="ID الطالب" wire:model="student_id">
      </div>
    @endif
  </div>

  <textarea class="form-control mb-2" rows="4" placeholder="نص الرسالة…" wire:model="message"></textarea>
  <button class="btn btn-primary" wire:click="send">إرسال الرسالة</button>

  @if($last)
    <pre class="mt-3 bg-light p-2 border rounded">{{ json_encode($last, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) }}</pre>
  @endif

  <hr class="my-3">
  <div class="d-flex gap-2">
    <a class="btn btn-outline-primary" href="{{ route('export',['type'=>'students','format'=>'csv']) }}">CSV الطلاب</a>
    <a class="btn btn-outline-primary" href="{{ route('export',['type'=>'attendance','format'=>'csv']) }}">CSV الحضور</a>
    <a class="btn btn-outline-primary" href="{{ route('export',['type'=>'behaviors','format'=>'csv']) }}">CSV المخالفات</a>
  </div>
</div>