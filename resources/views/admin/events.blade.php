@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des événements</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Lieu</th>
                            <th>Créateur</th>
                            <th>Participants</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                            <tr>
                                <td>{{ $event->id_event }}</td>
                                <td>{{ $event->Nom }}</td>
                                <td>{{ Str::limit($event->Description, 50) }}</td>
                                <td>{{ \Carbon\Carbon::parse($event->date_heure)->format('d/m/Y H:i') }}</td>
                                <td>{{ $event->lieu ?? 'N/A' }}</td>
                                <td>
                                    {{ $event->createur ? $event->createur->Nom . ' ' . $event->createur->Prenom : 'N/A' }}
                                </td>
                                <td>
                                    {{ $event->participants_count ?? $event->participants()->count() }} participants
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('events.edit', $event->id_event) }}" 
                                           class="btn btn-sm btn-primary">
                                            Modifier
                                        </a>
                                        <form action="{{ route('events.destroy', $event->id_event) }}" 
                                              method="POST" 
                                              style="display: inline-block;"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection