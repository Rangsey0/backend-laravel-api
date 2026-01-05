@extends('admin.layout')

@section('content')
<style>
    .page-title {
        color: #e6edf3;
        letter-spacing: 1px;
    }

    .btn-add {
        background: linear-gradient(135deg, #1f6feb, #388bfd);
        border: none;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-add:hover {
        filter: brightness(1.1);
    }

    .dark-table-card {
        background: linear-gradient(145deg, #161b22, #0d1117);
        border: 1px solid #21262d;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
        overflow: hidden;
    }

    .dark-table {
        margin-bottom: 0;
        color: #e6edf3;
    }

    .dark-table thead {
        background-color: #0d1117;
        border-bottom: 1px solid #21262d;
    }

    .dark-table th {
        color: #8b949e;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
    }

    .dark-table td {
        border-top: 1px solid #21262d;
        vertical-align: middle;
    }

    .dark-table tbody tr {
        transition: background 0.2s ease;
    }

    .dark-table tbody tr:hover {
        background-color: #161b22;
    }

    .btn-edit {
        background-color: #d29922;
        border: none;
        color: #0d1117;
        font-weight: 600;
    }

    .btn-delete {
        background-color: #f85149;
        border: none;
        font-weight: 600;
    }

    .views-badge {
        background-color: #21262d;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title">📚 Novels</h3>
    <a href="{{ route('admin.novels.create') }}" class="btn btn-add">
        ➕ Add Novel
    </a>
</div>

<div class="card dark-table-card">
    <div class="table-responsive">
        <table class="table dark-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Views</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($novels as $novel)
                <tr>
                    <td>{{ $novel->title }}</td>
                    <td>{{ $novel->author }}</td>
                    <td>
                        <span class="views-badge">
                            👁 {{ $novel->views }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.novels.edit',$novel->id) }}"
                            class="btn btn-edit btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('admin.novels.destroy',$novel->id) }}"
                            method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete btn-sm"
                                onclick="return confirm('Delete this novel?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($novels->isEmpty())
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No novels found
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection