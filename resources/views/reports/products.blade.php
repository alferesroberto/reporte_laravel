<!doctype html>
<html>
<head>
 <meta charset="utf-8">
 <title>Reporte de Productos</title>
 <style>
 table { width:100%; border-collapse: collapse; }
 th, td { border: 1px solid #000; padding: 6px; text-align: left; }
 </style>
</head>
<body>
 <h1>Reporte de Productos</h1>
 <table>
 <thead>
 <tr>
 <th>ID</th><th>Nombre</th><th>Precio</th><th>Cantidad</th>
 </tr>
 </thead>
 <tbody>
 @foreach($products as $p)
 <tr>
 <td>{{ $p->id }}</td>
 <td>{{ $p->name }}</td>
 <td>{{ number_format($p->price, 2) }}</td>
 <td>{{ $p->quantity }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
</body>
</html>