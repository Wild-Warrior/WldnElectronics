@extends('layout.app')

@section('content')
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: 'Segoe UI', sans-serif; background:#0c0c0e; color:#f0f0f2; }
nav { display:flex; align-items:center; justify-content:space-between; padding:1rem 2rem; background:#141416; border-bottom:1px solid #2a2a30; }
.logo { font-size:1.3rem; font-weight:700; color:#fff; }
.logo span { color:#e63946; }
.nav-badge { font-size:10px; background:#e63946; color:#fff; padding:2px 8px; border-radius:3px; margin-left:8px; }
.hero { padding:3rem 2rem; text-align:center; border-bottom:1px solid #2a2a30; }
.hero h1 { font-size:2.5rem; font-weight:800; color:#fff; margin-bottom:0.5rem; }
.hero h1 em { color:#e63946; font-style:normal; }
.hero p { color:#9898a6; font-size:0.95rem; }
.main { max-width:1100px; margin:0 auto; padding:2rem; }
.alert { background:#1e3a1e; border:1px solid #2ecc71; color:#2ecc71; border-radius:8px; padding:12px 16px; margin-bottom:1.5rem; font-size:0.875rem; }
.section-title { font-size:1.3rem; font-weight:700; color:#fff; margin-bottom:0.25rem; }
.section-sub { font-size:0.8rem; color:#5a5a68; font-family:monospace; margin-bottom:1.5rem; }
.grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(240px,1fr)); gap:1.25rem; margin-bottom:3rem; }
.card { background:#16161a; border:1px solid #2a2a30; border-radius:14px; overflow:hidden; transition:border-color 0.2s, transform 0.2s; }
.card:hover { border-color:#3a3a42; transform:translateY(-2px); }
.card-img { font-size:3.5rem; text-align:center; padding:1.5rem; background:#1c1c20; }
.card-body { padding:1rem; }
.card-cat { font-size:10px; font-family:monospace; letter-spacing:1.5px; text-transform:uppercase; color:#5a5a68; margin-bottom:4px; }
.card-name { font-size:0.95rem; font-weight:700; color:#fff; margin-bottom:4px; }
.card-desc { font-size:0.78rem; color:#5a5a68; line-height:1.5; margin-bottom:0.75rem; }
.card-footer { display:flex; align-items:center; justify-content:space-between; }
.card-price { font-family:monospace; font-size:1rem; font-weight:700; color:#e63946; }
.card-stock { font-size:11px; color:#5a5a68; }
.btn-del { background:none; border:1px solid #2a2a30; border-radius:6px; color:#5a5a68; padding:5px 10px; cursor:pointer; font-size:12px; transition:all 0.15s; }
.btn-del:hover { border-color:#e63946; color:#e63946; }
.add-section { background:#16161a; border:1px solid #2a2a30; border-radius:14px; padding:1.5rem; margin-bottom:3rem; }
.add-title { font-size:1rem; font-weight:700; color:#fff; margin-bottom:0.25rem; }
.add-sub { font-size:11px; font-family:monospace; color:#5a5a68; margin-bottom:1.25rem; }
.form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
.form-group { display:flex; flex-direction:column; gap:5px; }
.form-group.full { grid-column:1/-1; }
label { font-size:11px; color:#9898a6; font-weight:600; letter-spacing:0.5px; }
input, select, textarea { background:#0c0c0e; border:1px solid #2a2a30; border-radius:8px; color:#f0f0f2; padding:9px 13px; font-size:0.875rem; font-family:'Segoe UI',sans-serif; outline:none; transition:border-color 0.2s; width:100%; }
input:focus, select:focus, textarea:focus { border-color:#e63946; }
textarea { resize:vertical; min-height:70px; }
.form-error { font-size:11px; color:#e74c3c; }
.btn-submit { margin-top:1rem; padding:11px 28px; background:#e63946; color:#fff; border:none; border-radius:8px; font-size:0.9rem; font-weight:700; cursor:pointer; transition:background 0.2s; }
.btn-submit:hover { background:#c1121f; }
.empty { text-align:center; padding:3rem; color:#5a5a68; font-size:0.875rem; }
</style>

<link rel="stylesheet" href="master.css">

<nav>
    <div class="logo">Wldn<span>Electronics</span><span class="nav-badge text-primary"></span></div>
     <div style="font-size:0.8rem;color:#5a5a68;font-family:monospace">{{ $tasks->count() }} products in DB</div>
</nav>

<div class="hero">
    <h1>Tech <em>Accessories</em> Store</h1>
    <p>Welcome to WldnElectronics!</p>
</div>

<div class="main">

    {{-- SUCCESS FLASH --}}
    @if(session('success'))
        <div class="alert">✓ {{ session('success') }}</div>
    @endif

    {{-- PRODUCT GRID --}}
    <div class="section-title">All Products</div>
    <div class="section-sub">all products → {{ $tasks->count() }} </div>

    @if($tasks->isEmpty())
        <div class="empty">No products yet. Add one below or run the seeder!</div>
    @else
        <div class="grid">
            @foreach($tasks as $task)
            <div class="card">
                <div class="card-img">{{ $task->emoji }}</div>
                <div class="card-body">
                    <div class="card-cat">{{ $task->category }}</div>
                    <div class="card-name">{{ $task->title }}</div>
                    <div class="card-desc">{{ $task->description }}</div>
                    <div class="card-footer">
                        <div>
                            <div class="card-price">Rp {{ number_format($task->price, 0, ',', '.') }}</div>
                            <div class="card-stock">Stock: {{ $task->stock }}</div>
                        </div>
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-del">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

    {{-- ADD PRODUCT FORM --}}
    <div class="add-section">
        <div class="add-title">Add New Product</div>
        <div class="add-sub">Add new product here!</div>

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Wireless Earbuds">
                    @error('title')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category">
                        <option value="">-- Select --</option>
                        @foreach(['audio','input','display','storage','charging'] as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                        @endforeach
                    </select>
                    @error('category')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Price (Rp) *</label>
                    <input type="number" name="price" value="{{ old('price') }}" placeholder="e.g. 450000" min="0">
                    @error('price')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0">
                    @error('stock')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Emoji</label>
                    <input type="text" name="emoji" value="{{ old('emoji', '📦') }}" placeholder="📦">
                </div>
                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" placeholder="Short product description...">{{ old('description') }}</textarea>
                    @error('description')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>
            <button type="submit" class="btn-submit">Add Product →</button>
        </form>
    </div>

</div>
@endsection