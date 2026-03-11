@extends('admin.layouts.app')

@section('title', 'Список постов')

    @section('content')

        <div>
            <div>
                <h1 class="text-xl font-bold">Posts</h1>
                <p class="text-sm text-gray-400">Управляйте контентом блогов</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary cursor-pointer p-1 rounded-xl">Add Post</a>
        </div>
        <div class="glass rounded-2xl p-4 border border-white/10">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <input class="input" placeholder="Поиск по заголовку...">
                <select class="input">
                    <option>Статус: все</option>
                    <option>Черновик</option>
                    <option>Опубликован</option>
                </select>
                <select class="input">
                    <option value="">Сортировка: новые</option>
                    <option value="">Старые</option>
                    <option value="">По заголовку A-Z</option>
                </select>
                <button class="btn btn-outline">Сбросить</button>
            </div>
        </div>
        <div class="overflow-hidden rounded-2xl border border-white/10">
            <table class="w-full text-sm">
                <thead class="bg-white/5 text-gray-300">
                    <tr>
                        <th class="text-left px-4 py-3">ID</th>
                        <th class="text-left px-4 py-3">Заголовок</th>
                        <th class="text-left px-4 py-3">Статус</th>
                        <th class="text-left px-4 py-3">Дата</th>
                        <th class="text-right px-4 py-3">Действия</th>
                    </tr>
                </thead>
                <tbody class="[&>tr:nth-child(even)]:bg-white/5">
                    @foreach ($post as $post_one)
                        <tr>
                            <td class="px-4 py-3">{{ $post_one->id }}</td>
                            <td class="px-4 py-3"><a href="{{ route('admin.posts.show', $post_one->id) }}">{{ $post_one->title }}</a></td>
                            <td class="px-4 py-3"><span class="badge">{{ $post_one->is_published ? 'Опубликован' : 'В драфте' }}</span></td>
                            <td class="px-4 py-3">{{ $post_one->created_at?->format('d.m.Y') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2 justify-end">
                                    <a href="{{ route('admin.posts.edit', $post_one->id) }}" class="btn btn-outline">Редактировать</a>
                                    <form action="{{ route('admin.posts.destroy', $post_one->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline cursor-pointer">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>    
                    @endforeach
                    
                </tbody>
            </table>
        </div>
        <div class="flex items-center justify-center gap-2">
            {{ $post->links() }}
        </div>
    @endsection