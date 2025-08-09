<!DOCTYPE html>
<html>
    <head>
        <title>Lista de produtos</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <h1>Listagem de Contatos</h1>
        @foreach($products as $product)
        <div>
            <p>{{ $product->name }}</p>
            <p>{{ $product->price }}</p>
            <p>{{ $product->id }}</p>
        </div> 
        @endforeach

    </body>
</html>