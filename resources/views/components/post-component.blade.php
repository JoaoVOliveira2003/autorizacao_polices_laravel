<div class="card mt-4 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2 text-muted small">
            <span>
                <strong>Autor:</strong> {{ $post->user->name }}
            </span>
            <span>
                {{ $post->created_at->format('d/m/Y') }}
            </span>
        </div>
        <h5 class="card-title mt-2">
            {{ $post->title }}
        </h5>
        <p class="card-text text-secondary">
            {{ $post->content }}
        </p>


        <div class="d-flex gap-5">
            @can('update',$post)
                <a href="{{ route('updatePost',['id'=> $post->id]) }}">Pode atualizar</a>
            @endcan
        </div>
        <div class="d-flex gap-5">
            @can('delete',$post)
                <a href="{{ route( 'deletePost',['id'=> $post->id]) }}">Pode deletar</a>
            @endcan
        </div>
    </div>
</div>
