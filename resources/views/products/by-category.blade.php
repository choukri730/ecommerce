<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits de {{ $category->name }}</title>
</head>
<body>
    <h1>Produits de la catégorie : {{ $category->name }}</h1>

    <p><a href="{{ route('categories.index') }}">Retour aux catégories</a></p>

    @if ($products->isEmpty())
        <p>Aucun produit dans cette catégorie.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix (MAD)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->price }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>