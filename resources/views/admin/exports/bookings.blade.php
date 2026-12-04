<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Export Booking</title></head>
<body>
<h2>Data Booking</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
<tr><th>Kode</th><th>Penyewa</th><th>Kost</th><th>Kamar</th><th>Status</th><th>Total</th><th>Check-in</th></tr>
@foreach($bookings as $b)
<tr>
<td>{{ $b->booking_code }}</td>
<td>{{ $b->user?->name }}</td>
<td>{{ $b->room?->kost?->name }}</td>
<td>{{ $b->room?->room_number }}</td>
<td>{{ $b->status }}</td>
<td>{{ $b->total_price }}</td>
<td>{{ $b->check_in_date }}</td>
</tr>
@endforeach
</table>
</body>
</html>
