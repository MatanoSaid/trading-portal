<!DOCTYPE html>
<html>
<head>
    <title>Test Upload</title>
</head>
<body>
    <h1>Test File Upload</h1>
    
    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif
    
    @if(session('error'))
        <div style="color: red;">{{ session('error') }}</div>
    @endif
    
    <form method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="photo">
        <button type="submit">Upload</button>
    </form>
    
    <hr>
    
    <h2>Current User:</h2>
    <p>Name: {{ $user->name }}</p>
    <p>Profile Photo: {{ $user->profile_photo ?? 'null' }}</p>
    
    @if($user->profile_photo)
        <h3>Image:</h3>
        <img src="{{ asset('storage/' . $user->profile_photo) }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
        <p>URL: {{ asset('storage/' . $user->profile_photo) }}</p>
    @endif
</body>
</html>