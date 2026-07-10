<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkUp</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Navbar style LinkedIn -->
    <nav class="bg-white border-b border-gray-200 h-14 flex items-center px-6 sticky top-0 z-50 shadow-sm">
        <div class="max-w-4xl w-full mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="bg-blue-600 text-white font-black px-2.5 py-1 rounded text-lg tracking-wide">in</span>
                <span class="font-bold text-gray-900 text-lg tracking-tight hidden sm:block">LinkUp</span>
            </div>
            <div class="flex items-center space-x-1 text-gray-500 font-medium text-xs">
                <span class="text-blue-600 border-b-2 border-blue-600 py-4 px-3 flex items-center cursor-pointer">
                    🏠 Accueil
                </span>
            </div>
        </div>
    </nav>

    <!-- Main Content Direct -->
    <main class="py-8">
        <div class="max-w-4xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Colonne Profil (Gauche) -->
            <div class="md:col-span-1 hidden md:block">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 text-center">
                    <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full mx-auto flex items-center justify-center font-bold text-xl border-2 border-white shadow-sm mb-3">
                        U
                    </div>
                    <h3 class="font-bold text-gray-900 text-sm">Session Test</h3>
                    <p class="text-xs text-gray-500 mt-1">Membre LinkUp</p>
                </div>
            </div>

            <!-- Fil d'actualité (Centre) -->
            <div class="md:col-span-2 space-y-6">

                <!-- Message de succès après création du post ou commentaire -->
                @if(session('success'))
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm shadow-sm">
                        ✨ {{ session('success') }}
                    </div>
                @endif
                
                <!-- 📥 Formulaire de création de Post -->
                <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200">
                    <form action="{{ route('posts.store') }}" method="POST">
                        @csrf
                        <div class="flex items-start space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold rounded-full flex items-center justify-center text-sm shadow-sm">
                                U
                            </div>
                            <div class="flex-1">
                                <textarea 
                                    name="content" 
                                    rows="3" 
                                    class="w-full border-0 focus:outline-none focus:ring-0 text-sm text-gray-800 placeholder-gray-400 resize-none pt-2" 
                                    placeholder="Quoi de neuf ? Partagez vos idées..."
                                    required></textarea>
                            </div>
                        </div>
                        
                        <div class="border-t border-gray-100 pt-3 mt-2 flex justify-end">
                            <button 
                                type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-5 py-2 rounded-full transition shadow-sm cursor-pointer">
                                Publier
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Les Posts existants (US 5.1 & US 5.2) -->
                @forelse($posts as $post)
                    <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 transition hover:shadow-md">
                        
                        <!-- Header du Post (Auteur) -->
                        <div class="flex items-center justify-between w-full">
                            <div class="flex items-center space-x-3 mb-4">
                                @if($post->user->image_url)
                                    <img src="{{ $post->user->image_url }}" alt="{{ $post->user->name }}" class="w-11 h-11 rounded-full object-cover shadow-sm">
                                @else
                                    <div class="w-11 h-11 bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-bold rounded-full flex items-center justify-center shadow-sm text-sm">
                                        {{ substr($post->user->name, 0, 1) }}
                                    </div>
                                @endif

                                <div>
                                    <h4 class="font-bold text-sm text-gray-900 leading-tight">
                                        <a href="#" class="hover:text-blue-600 hover:underline">
                                            {{ $post->user->name }}
                                        </a>
                                    </h4>
                                    <p class="text-xs text-gray-500 font-normal mt-0.5">
                                        {{ $post->user->headline }} @if($post->user->company) @ {{ $post->user->company }} @endif
                                    </p>
                                    <span class="text-[10px] text-gray-400 block mt-0.5">
                                        {{ $post->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Contenu du Post -->
                        <div class="text-gray-800 text-sm leading-relaxed whitespace-pre-line mb-4">
                            {{ $post->content }}
                        </div>

                        <!-- 📊 Compteurs d'interactions & Like Button (US 5.3) -->
                        <div class="flex items-center justify-between text-xs text-gray-500 border-t border-b border-gray-100 py-2 my-3">
                            <div>
                                <span class="font-medium">👍 Like</span>
                            </div>
                            <div>{{ $post->comments->count() }} comments</div>
                        </div>

                        <!-- 💬 Section de Discussion (US 5.1 & US 5.2) -->
                        <div class="mt-4 space-y-3">
                            
                            <!-- Liste des commentaires existants -->
                            @if($post->comments)
                                @foreach($post->comments as $comment)
                                    <div class="bg-gray-50 p-3 rounded-xl text-xs border border-gray-100 flex justify-between items-start">
                                        <div>
                                            <span class="font-bold text-gray-900 block">{{ $comment->user->name }}</span>
                                            <span class="text-[10px] text-gray-400 block mb-1">{{ $comment->user->headline }}</span>
                                            <p class="text-gray-700 mt-1">{{ $comment->content }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            @endif

                            <!-- Formulaire pour rédiger un commentaire professionnel -->
                            <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-3">
                                @csrf
                                <div class="flex items-center space-x-2">
                                    <input 
                                        type="text" 
                                        name="content" 
                                        class="flex-1 bg-gray-100 border border-gray-200 rounded-full px-4 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500" 
                                        placeholder="Laissez un commentaire professionnel..." 
                                        required 
                                        maxlength="500">
                                    <button 
                                        type="submit" 
                                        class="bg-gray-200 hover:bg-blue-600 hover:text-white text-gray-700 font-semibold text-[11px] px-3 py-2 rounded-full transition cursor-pointer">
                                        Répondre
                                    </button>
                                </div>
                            </form>

                        </div>

                    </div>
                @empty
                    <div class="bg-white p-8 rounded-xl border border-dashed border-gray-300 text-center text-gray-400 text-sm">
                        📭 Aucun post n'a encore été publié sur le fil d'actualité.
                    </div>
                @endforelse

            </div>
        </div>
    </main>

</body>
</html>