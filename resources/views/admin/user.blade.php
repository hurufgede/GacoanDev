@extends(templates.master);

@section('content');
<div class="card">
    <div class="card-header">
        Data User

        <a href="{{ route('users.create') }}" class="btn btn-primary float-right">Tambah</a>
    </div>
    <div class="card_body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Nama_Jabatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{( $loop->iteration )}</td>
                    <td>{( $user->name )}</td>
                    <td>{( $user->email )}</td>
                    <td>{( $user->nama_jabatan )}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endextends