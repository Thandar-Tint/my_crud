
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .grid-container {
            display: grid;
            grid-template-columns: 50px 1fr 1fr 1fr 2fr;  /* 5 columns */
            gap: 10px;
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .grid-header {
            font-weight: bold;
            background-color: #f0f0f0;
            text-align: center;
            padding: 10px;
            border-radius: 4px;
        }

        .grid-item {
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .no-data {
            grid-column: 1 / -1; /* span all columns */
            text-align: center;
            color: #666;
            padding: 15px;
            background-color: #fafafa;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>Product List</h1>
<form action="{{ route('product.list') }}" method="GET" style="margin-bottom: 20px;">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name">
    <button type="submit">Search</button>
</form>


<div class="grid-container">
     
    <div class="grid-header">ID</div>
    <div class="grid-header">Name</div>
    <div class="grid-header">Qty</div>
    <div class="grid-header">Price</div>
    <div class="grid-header">Description</div>

    
    @forelse ($products as $p)
        <div class="grid-item">{{ $p->id }}</div>
        <div class="grid-item">{{ $p->name }}</div>
        <div class="grid-item">{{ $p->qty }}</div>
        <div class="grid-item">{{ $p->price }}</div>
        <div class="grid-item">{{ $p->description }}</div>
    @empty
        <div class="no-data">No products found.</div>
    @endforelse
</div>

</body>
</html>


<!-- ================================= -->

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>

    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #f4f4f4; 
            margin: 0; 
            padding: 30px; 
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 32px;
        }

        .search-box {
            text-align: center;
            margin-bottom: 20px;
        }

        .search-box input {
            width: 250px;
            padding: 8px 12px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
        }

        tr:hover td {
            background: #fafafa;
        }

        .no-data {
            text-align: center;
            padding: 18px;
            color: #777;
        }
    </style>
</head>
<body>

<h1>Product List</h1>

<div class="search-box">
    <input type="text" id="search" placeholder="Search by product name..." autocomplete="off">
</div> 

<! tocomplete="off", Browser history suggestions မပြချင်လို့ -->
<!--
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Qty</th>
            <th>Price</th>
            <th>Description</th>
        </tr>
    </thead>

    <tbody id="productRows">
    
        @foreach ($products as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->qty }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->description }}</td>
            </tr>
        @endforeach

        @if ($products->count() == 0)
            <tr><td colspan="5" class="no-data">No products found.</td></tr>
        @endif
    </tbody>
</table>


<script>
// Step 1 — DOM Loaded=====
document.addEventListener('DOMContentLoaded', function () {//HTML အကုန် load ပြီးမှ script run

    //Step 2 — HTML elementတွေကို variable မှာသိမ်း=====
    const searchInput = document.getElementById('search');
    const tbody       = document.getElementById('productRows');
    /*
    HTML elementတွေကို variable မှာသိမ်း
    tbody = <tbody id="productRows"> Ajax နဲ့ လာမယ့် <tr>...</tr> rows တွေ ထည့်မယ့်နေရာ

    timer = debounce function (search တစ်ကြိမ်အလိုလို Ajax မပို့အောင်)
    */
    let timer = null;

    //Step 3 — User keys pressed (keyup event)=====
    searchInput.addEventListener('keyup', function () {
        const q = this.value;


        //Step 4 — Debounce =====
        clearTimeout(timer); //သတ်မှတ်ထားတဲ့ timer ကို cancel လုပ်တယ်

        //Step 5 — 300ms နောက်မှ Ajax ပို့မယ်
        timer = setTimeout(function () { //setTimeout() ကို timer တစ်ခုဖန်တီးထားတယ်


            //Step 6 — Laravel route + query=====
            const url = "{{ route('product.list') }}?search=" + encodeURIComponent(q);
            //encodeURIComponent(q) space, &, %, = စသည်တို့ပါရင် route မပျက်အောင် encode လုပ်ခြင်း


            //Step 7 — Ajax Request (fetch)
            fetch(url, { //Ajax Request
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'   // Laravel -> $request->ajax() true
                }
            })


            //Step 8 — Server response ကို text(html) အဖြစ် ပြောင်း
            .then(response => response.text())

            //Step 9 — Server က HTML rows ကို table ထဲထည့်=====
            .then(html => {
                console.log('Ajax success');
                tbody.innerHTML = html;
            })

            //Step 10 — Ajax Error Handle
            .catch(err => {
                console.error('Ajax error', err);
            });
        //Step 11 — Debounce delay 300 ms
        }, 300); 

    });

});
</script>

</body>
</html>

