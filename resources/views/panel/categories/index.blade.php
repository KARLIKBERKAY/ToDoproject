@extends('panel.layout.app')


@section('content')
    <div class="card p-3" >
        <div class="card-header">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{session('success')}}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapalı"></button>
                </div>

            @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        {{session('error')}}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapalı"></button>
                    </div>

                @endif


                <h3>kategoriler</h3>
            <a href="{{route('panel.categorycreatePage')}}" class="btn btn-success">Yeni kategori oluştur</a>


        </div>
        <div class="card-body">

            <div class="card">
                <h5 class="card-header">kategori listesi</h5>
                <p class="ms-5">kategori listesi aşşağıdaki tabloda bulunmaktadır.</p>
                <div class="table-responsive text-nowrap">

                    @if($kategoriler->first())
                        <table class="table">

                        </table>
                    @else
                        <p>Henüz hiç kategori oluşturmadınız .</p>


                    @endif

                    <table class="table">
                        <thead>
                        <tr>

                            <th>Kategori Adı</th>
                            <th>Kullanıcı</th>
                            <th>Durum</th>
                            <th>Oluşturulma Tarihi</th>
                            <th>İşlemler</th>
                        </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($kategoriler as $k)
                                <tr>
                                    <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong>{{$k->name}}</strong></td>
                                   <td>
                                   </td>
                                    <td>
                                        @if($k->is_active==1)
                                            aktif
                                        @else
                                            pasif
                                        @endif




                                    </td>
                                    <td> {{ optional($k->created_at)->diffForHumans() ?? 'Tarih yok'  }}</td>
                                    <td><a href="{{route('panel.categoryUpdatePage',$k->id)}}" class="btn btn-info">Güncelle</a>

                                        <a  href="{{ route('panel.categoryDelete', $k->id) }}" class="btn btn-danger">Sil</a>


                                </tr>

                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>
        </div>
       <table></table>
    </div>
@endsection


