<div>
   <ul> 
    @foreach($posts as $post)
        <li>
            <h3>{{ $post['title'] }}</h3>
            <p>{{ $post['content'] }}</p>
        </li>
    @endforeach
   </ul>
</div>
