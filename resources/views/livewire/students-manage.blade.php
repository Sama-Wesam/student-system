<div class="card p-3">
  <h5 class="mb-3">إدارة الطلاب</h5>
  @if(session('ok')) <div class="alert alert-success p-2">{{ session('ok') }}</div> @endif

  <div class="row g-2 mb-3">
    <div class="col-md-4"><input class="form-control" placeholder="ابحث باسم الطالب…" wire:model.debounce.400ms="q"></div>
    <div class="col-md-3">
      <select class="form-select" wire:model="grade">
        <option value="">كل المراحل</option>
        @foreach($grades as $g)<option value="{{ $g }}">{{ $g }}</option>@endforeach
      </select>
    </div>
    <div class="col-md-2">
      <select class="form-select" wire:model="section">
        <option value="">كل الشعب</option>
        @foreach($sections as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
      </select>
    </div>
    <div class="col-md-2">
      <select class="form-select" wire:model="status">
        <option value="">كل الحالات</option>
        <option value="active">منتظم</option>
        <option value="transferred">منقول/مؤرشف</option>
        <option value="graduated">متخرج</option>
      </select>
    </div>
    <div class="col-md-1 d-grid">
      <a class="btn btn-outline-primary" href="{{ route('export',['type'=>'students','format'=>'csv']) }}">CSV</a>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-sm align-middle">
      <thead><tr><th>الاسم</th><th>المرحلة</th><th>الشعبة</th><th>الجوال</th><th>الحالة</th><th></th></tr></thead>
      <tbody>
        @forelse($rows as $r)
          <tr>
            <td>{{ $r->name ?? $r->full_name }}</td>
            <td>{{ $r->grade }}</td>
            <td>{{ $r->class }}</td>
            <td>{{ $r->phone ?? '-' }}</td>
            <td>{{ $r->status }}</td>
            <td class="text-nowrap">
              @if($r->status!=='transferred')
                <button wire:click="archive({{ $r->id }})" class="btn btn-sm btn-outline-danger">أرشفة</button>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="6">لا توجد بيانات.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{ $rows->links() }}
</div>
