<div class="row g-3">
  <div class="col-lg-5">
    <div class="card p-3">
      <h6 class="mb-3">تسجيل مخالفة</h6>
      @if(session('ok')) <div class="alert alert-success p-2">{{ session('ok') }}</div> @endif

      <input class="form-control mb-2" placeholder="ابحث عن الطالب…" wire:model.debounce.300ms="search">
      <select class="form-select mb-2" wire:model="student_id">
        <option value="">— اختر الطالب —</option>
        @foreach($students as $s)<option value="{{ $s->id }}">{{ $s->name ?? $s->full_name }}</option>@endforeach
      </select>

      <div class="d-flex gap-2 mb-2">
        <input type="datetime-local" class="form-control" wire:model="date">
        <select class="form-select" wire:model="severity">
          <option value="low">منخفض</option><option value="medium">متوسط</option><option value="high">عالٍ</option>
        </select>
      </div>
      <input class="form-control mb-2" placeholder="الفئة (سلوكية/تعليمية…)" wire:model="category">
      <textarea class="form-control mb-2" rows="2" placeholder="ملاحظات (اختياري)" wire:model="notes"></textarea>
      <button class="btn btn-primary w-100" wire:click="save">حفظ</button>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card p-3">
      <h6 class="mb-3">السجل</h6>
      <div class="table-responsive">
        <table class="table table-sm">
          <thead><tr><th>الطالب</th><th>التاريخ</th><th>الفئة</th><th>الشدة</th><th>ملاحظات</th></tr></thead>
          <tbody>
            @foreach($rows as $e)
              <tr>
                <td>{{ $e->student->name ?? $e->student->full_name }}</td>
                <td>{{ $e->date }}</td>
                <td>{{ $e->category }}</td>
                <td>{{ $e->severity }}</td>
                <td>{{ $e->notes }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      {{ $rows->links() }}
    </div>
  </div>
</div>