<h2>New Project Created</h2>

<p>A new project has been created successfully.</p>

<p><strong>Project Name:</strong> {{ $project->name }}</p>

<p><strong>Description:</strong> {{ $project->description }}</p>

<p><strong>Status:</strong> {{ $project->status }}</p>

<hr>

<h3>Created By</h3>

<p><strong>Name: </strong>{{$creator->name}}</p>
<p><strong>Email: </strong>{{$creator->email}}</p>
<p><strong>Role: </strong>{{$creator->role}}</p>