@foreach($ressources as $ressource)
    <li>
        {{ $ressource->nom }}
        <a href="{{ route('ressources.show', ['id' => $ressource->id]) }}">
            Voir le détail
        </a>
    </li>
@endforeach