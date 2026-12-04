
@extends(backpack_view('admin_layout'))

@section('before_content_widgets')
    @foreach (app('widgets')->where('section', 'before_content') as $widget)
        <div data-test-widget="{{ $widget->name }}">{{ $widget->content['body'] ?? '' }}</div>
    @endforeach
@endsection

@section('content')
@endsection
