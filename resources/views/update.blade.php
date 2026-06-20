<div>
    <!-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius -->
    <form action="{{'up2/'.$r->id}}}}" method="POST">
        @csrf
        <input type="text" placeholder="enter your name" value="{{$r->name}}" name="name">
        <input type="password" placeholder="enter your password" value="{{$r->password}}" name="password">
        <input type="submit" value="update">
    </form>
</div>
