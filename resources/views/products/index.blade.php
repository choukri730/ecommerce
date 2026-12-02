<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des produits</title>
</head>
<body>
    <h1>Liste des produits</h1>

    @if (session('success'))
        <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
    @endif

    @error('quantity')
        <p style="color: red;">{{ $message }}</p>
    @enderror

    <p>
        <a href="{{ route('products.create') }}">Ajouter un produit</a> |
        <a href="{{ route('cart.index') }}">Voir le panier</a>
    </p>

    @if ($products->isEmpty())
        <p>Aucun produit n'existe pour le moment.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix (MAD)</th>
                    <th>Catégorie</th>
                    <th>Panier</th>
                    <th>Actions</th> <!-- Ajout de la colonne Actions -->
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->description }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->category->name ?? 'Aucune' }}</td>
                        
                        <!-- Formulaire Panier -->
                        <td>
                            <form action="{{ route('cart.add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" value="1" min="1" style="width: 60px;">
                                <button type="submit">Ajouter au panier</button>
                            </form>
                        </td>

                        <!-- Boutons CRUD (Voir, Modifier, Supprimer) -->
                        <td style="white-space: nowrap;">
                            <!-- Voir (Show) -->
                            <a href="{{ route('products.show', $product->id) }}">Voir</a> | 
                            
                            <!-- Modifier (Edit) -->
                            <a href="{{ route('products.edit', $product->id) }}">Modifier</a> | 
                            
                            <!-- Supprimer (Destroy) -->
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Voulez-vous vraiment supprimer ce produit ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: red; border: none; background: none; cursor: pointer; text-decoration: underline; padding: 0; font-size: 16px;">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>