@extends('admin.layout')

@section('content')
<style>
    .dark-card {
        background: linear-gradient(145deg, #161b22, #0d1117);
        border: 1px solid #21262d;
        border-radius: 16px;
        color: #e6edf3;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
    }

    .dark-card h3 {
        color: #e6edf3;
        margin-bottom: 20px;
        letter-spacing: 1px;
    }

    .dark-form label {
        color: #8b949e;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .dark-form .form-control {
        background-color: #0d1117;
        border: 1px solid #21262d;
        color: #e6edf3;
        border-radius: 10px;
    }

    .dark-form .form-control:focus {
        background-color: #0d1117;
        border-color: #58a6ff;
        color: #e6edf3;
        box-shadow: 0 0 0 0.15rem rgba(88, 166, 255, 0.25);
    }

    .dark-form textarea {
        resize: vertical;
        min-height: 120px;
    }

    .btn-dark-save {
        background: linear-gradient(135deg, #238636, #2ea043);
        border: none;
        border-radius: 10px;
        padding: 8px 20px;
        font-weight: 600;
    }

    .btn-dark-save:hover {
        filter: brightness(1.1);
    }
</style>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card dark-card">
                <div class="card-body">
                    <h3>➕ Add Novel</h3>

                    <form method="POST"
                        action="{{ route('admin.novels.store') }}"
                        enctype="multipart/form-data"
                        class="dark-form">
                        @csrf

                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text"
                                name="title"
                                class="form-control"
                                placeholder="Enter novel title"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Author</label>
                            <input type="text"
                                name="author"
                                class="form-control"
                                placeholder="Enter author name"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Description</label>
                            <textarea name="description"
                                class="form-control"
                                placeholder="Short description of the novel..."></textarea>
                        </div>

                        <div class="text-end">
                            <button class="btn btn-dark-save">
                                💾 Save Novel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection