@extends('panel.layout.app')


@section('content')


    <div class="card p-3">
    <div class="card-header">
        <h2>görev oluştur</h2>
    </div>

        <div class="card-body">
            <form action="{{route('panel.addtask')}} "method="post" >
                @csrf
                <div>
                    <label for="defaultFormControlInput" class="form-label">Başlık</label>
                    <input type="text" class="form-control" name="title">
                    <label for="defaultFormControlInput" class="form-label">içerik</label>
                    <input type="text" class="form-control" name="content">
                    <label for="defaultFormControlInput" class="form-label">Kategori :</label>
                    <select name="category"id=""class="form-control">
                        <option selected value="" disabled>lütfen seçim yapınız </option>
                        @foreach($categories as $c)
                            <option value="{{$c->id}}">{{$c->name}}</option>

                        @endforeach
                    </select>

                    <label for="defaultFormControlInput" class="form-label">durum</label>
                    <select name="status"id=""class="form-control">
                        <option selected value="" disabled>lütfen seçim yapınız </option>
                        <option value="0">yapılmadı</option>
                        <option value="1">yapılıyor</option>
                        <option value="2">ertelendi</option>
                        <option value="3">iptal oldu</option>
                    </select>

                    <label for="defaultFormControlInput" class="form-label">son tarih</label>
                    <input type="datetime-local" class="form-control"  name="deadline">

                    <button type="submit" class="btn btn-success mt-3">kaydet</button>


                </div>
            </form>
        </div>
    </div>

@endsection

