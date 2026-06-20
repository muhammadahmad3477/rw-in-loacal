<div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
    <h1>display type</h1>
    <table>
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>options</th>
        </tr>
        @foreach ($a as $item)
        <tr>
            <td>{{$item->id}}</td>
            <td>{{$item->name}}</td>
            <td>{{$item->password}}</td>
            <td><a href="{{'del/'.$item->id}}">delete</a></td>
            <td><a href="{{'up/'.$item->id}}">update</a></td>
            <td><a href="wel">add new user</a></td>
        </tr>    
        @endforeach
    </table>
</div>
