@forelse ($products as $p) 
<tr>
    <td>{{ $p->id }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->qty }}</td>
    <td>{{ $p->price }}</td>
    <td>{{ $p->description }}</td>
</tr>
@empty
<tr>
    <td colspan="5" class="no-data">No products found.</td>
</tr>
@endforelse

<!-- 
=======================================

$products ဆိုတဲ့ list ထဲက item တွေကို တစ်ခုချင်း loop
@ = Blade ရဲ့ magic command starter
“Laravel, I’m writing a Blade command now!” signal
Example:
    @if = Laravel, please start IF
    @foreach = Laravel, please loop
    @empty = Laravel, list is empty
    @endforelse = Laravel, stop loop -->