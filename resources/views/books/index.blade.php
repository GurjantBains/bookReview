@extends('layouts.app')

@section('content')
    <h1 class="mb-10 text-2xl">Books</h1>

    <form class="flex gap-3">
        <input type="text" name="title" placeholder="Search by Title" class="input mb-4"
        value="{{request('title')}}">
        <input type="hidden" name="filter" value="{{request('filter')}}"/>
        <button class="btn cursor-pointer">Search</button>
        <a href="{{route('books.index')}}" class="btn ">Reset</a>
    </form>
    <div class="filter-container mb-4 flex">
        @php
            $filters = [
                '' => 'Latest',
                'popular_last_month'=>'Popular Last Month',
                'popular_last_6month'=>'Popular Last 6 Month',
                'highest_rated_last_month'=>'Highest Rated Last Month',
                'highest_rated_last_6month'=>'Highest Rated Last 6 Month',
                ]
        @endphp
        @foreach($filters as $key=> $filter)
            <a href="{{route('books.index',[...request()->query(),'filter'=>$key]) }}"
               class="{{ request('filter') == $key?'filter-item-active':'filter-item' }}">
                {{ $filter }}<a/>
        @endforeach
    </div>
    <ul>
        @forelse($books as $book)
            @include('books.item',[$book])
        @empty
            <li class="mb-4">
                <div class="empty-book-item">
                    <p class="empty-text">No books found</p>
                    <a href="{{route('books.index')}}" class="reset-link">Reset criteria</a>
                </div>
            </li>
        @endforelse
        {{$books->links() }}
    </ul>
@endsection

