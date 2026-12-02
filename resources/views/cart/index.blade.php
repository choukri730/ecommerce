<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon panier</title>
</head>
<body>
    <h1>Mon panier</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @error('quantity')
        <p style="color: red;">{{ $message }}</p>
    @enderror

    <p><a href="{{ route('products.index') }}">Continuer mes achats</a></p>

    @if ($items->isEmpty())
        <p>Votre panier est vide.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix (MAD)</th>
                    <th>Quantité</th>
                    <th>Sous-total (MAD)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->product->price }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" style="width: 60px;">
                                <button type="submit">Modifier</button>
                            </form>
                        </td>
                        <td>{{ $item->getSubtotal() }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Total : {{ $total }} MAD</h3>

        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Vider le panier</button>
        </form>
    @endif
</body>
</html>