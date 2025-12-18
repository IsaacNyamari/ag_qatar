@extends('layouts.app')
@section('title', 'Add Setting')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-8">
                <form action="{{ route('admin.settings.store') }}" method="POST">
                    @csrf
                    <div class="form-group"><label for="key">Key</label>
                        <input type="text" id="key" name="key" class="form-control">
                        @error('key')
                            {{ $message }}
                        @enderror
                    </div>
                    <div class="form-group"><label for="value">Value</label>
                        <input type="text" id="value" name="value" class="form-control">
                        @error('value')
                            {{ $message }}
                        @enderror
                    </div>
                    <div class="form-group"><label for="description">Description</label>
                        <textarea type="text" rows="10" id="description" name="description" class="form-control"> </textarea>
                        @error('description')
                            {{ $message }}
                        @enderror
                    </div>
                    <button class="form-control bt btn-success">
                        <i class="fa fa-save" aria-hidden="true"></i> Add Setting
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
