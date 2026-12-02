<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du produit</title>
</head>
<body>
    <h1>Détails du produit</h1>

    <p><strong>ID :</strong> {{ $product->id }}</p>
    <p><strong>Nom :</strong> {{ $product->name }}</p>
    <p><strong>Description :</strong> {{ $product->description }}</p>
    <p><strong>Prix :</strong> {{ $product->price }} MAD</p>
    <p><strong>Catégorie :</strong> {{ $product->category->name ?? 'Aucune' }}</p>

    <br>
    <a href="{{ route('products.index') }}">⬅ Retour à la liste</a>
</body>
</html>