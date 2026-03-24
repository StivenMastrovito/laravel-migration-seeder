@extends('layouts.master')

@section('content')
    <h1>TRENI</h1>
    <table class="table table-dark table-striped-columns">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Compagnia</th>
                <th scope="col">Partenza</th>
                <th scope="col">Orario Partenza</th>
                <th scope="col">Arrivo</th>
                <th scope="col">Orario Arrivo</th>
            </tr>
        </thead>
    <tbody>
        @for($i = 0; $i < count($trains); $i++)
          <tr>
            <th scope="row">{{$i + 1}}</th>
            <td>{{$trains[$i]['company']}}</td>
            <td>{{$trains[$i]['start_station']}}</td>
            <td>{{$trains[$i]['start_date']}}</td>
            <td>{{$trains[$i]['end_station']}}</td>
            <td>{{$trains[$i]['end_date']}}</td>
        </tr>  
        @endfor
        
    </tbody>
    </table>
@endsection