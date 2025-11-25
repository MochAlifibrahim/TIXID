@extends('template.app')
@section('content')
    <div class="container my-5">
         <form method="POST" action="{{route('staff.schedule.update', $schedule['id']) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="cinema_id" class="col-form-label">Bioskop :</label>
                                <input type="text" name="cinema_id" id="cinema_id"
                                 value="{{ $schedule['cinema'] ['name'] }}"
                                  class="form-control" disabled>
                                  @error('cinema_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga</label>
                                <input type="text" name="" id="">
                            </div>
                                
                            <div class="mb-3">
                                <label for="movie_id" class="col-form-label">Film :</label>
                                 <input type="text" name="movie_id" id="movie_id" value="{{$schedule['movie']['title'] }}"
                                class="form-control" disabled>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga :</label>
                                <input type="number" name="price" id="price" class="form-control
                                 @error('price') is-invalid @enderror" value="{{$schedule['price'] }}">
                                @error('price')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                @if ($errors->has('hours.*'))
                                <small class="text-danger">{{$errors->first('hours.*')}}</small>
                                @endif
                                <label for="hours" class="form-label">Jam Tayang :</label>
                                @foreach ($schedule['hours'] as $index => $hours)
                                <div class="d-flex align-items-center hour-item">
                                    <input type="time" name="hours[]" id="hours" class="form-control my-2"
                                    value="{{ $hours}}">
                                    @if ($index > 0)
                                    <i class="fa-solid fa-circle-xmark text-danger mx-2" 
                                    style="font-size: 1.5rem; cursor: pointer"
                                    onclick="this.closet('.hour-item'). remove()"></i>
                                    @endif
                                </div>
                                @endforeach
                                <div id="additionalInput"></div>
                                <span class="text-primary my-3" style="cursor: pointer"></span>
                                <input type="time" name="hours[]" id="hours" class="form-control">                                {{-- wadah untuk perubahan input dari js --}}
                                <div id="additionalInput"></div>
                                <span class="text-primary mt-3" style="cursor: pointer" onclick="addInput()">+Tambah Input</span>
                                @if ($errors->has('hours.*'))
                                <br>
                                <small class="text-danger">{{$errors->first('hours.*') }}</small> 
                                @endif
                            </div>
                    </div>
                        <button type="submit" class="btn btn-primary">Kirim</button>
              </div>
        </form>
    </div>
@endsection

@push('script')
<script>
    function addInput() {
        let content = `<div class="d-flex align-items-center hours-additional">
            <input type="time" name="hours[]" id="hours" class="form-control my-2" value="{{$hours}}>
            <i class="fa-solid fa-circle-xmark text-danger mx-2" style="font-size 1.5rem; cursor: pointer;" onclick="this.closet('.hours-additional').remove()"></i>
            </div>`
            document.querySelector('#additionalInput').innerHTML += content;
    }
</script>
@endpush