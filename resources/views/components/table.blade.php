<table class="table table-bordered">
    <thead>
        <tr><th>#</th> @foreach($headers as $header) <th>{{ $header }}</th> @endforeach </tr>
    </thead>
    <tbody>
        {{ $slot }}
    </tbody>
</table>