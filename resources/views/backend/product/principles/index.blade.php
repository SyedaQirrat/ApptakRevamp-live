@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
	<div class="align-items-center">
		<h1 class="h3">{{translate('All Manufacturers')}}</h1>
	</div>
</div>

<div class="row">
	<div class="@if(auth()->user()->can('add_principle')) col-lg-7 @else col-lg-12 @endif">
		<div class="card">
		    <div class="card-header row gutters-5">
				<div class="col text-center text-md-left">
					<h5 class="mb-md-0 h6">{{ translate('Manufacturers') }}</h5>
				</div>
				<div class="col-md-4">
					<form class="" id="sort_principles" action="" method="GET">
						<div class="input-group input-group-sm">
					  		<input type="text" class="form-control" id="search" name="search"@isset($sort_search) value="{{ $sort_search }}" @endisset placeholder="{{ translate('Type name & Enter') }}">
						</div>
					</form>
				</div>
		    </div>
		    <div class="card-body">
		        <table class="table aiz-table mb-0">
		            <thead>
		                <tr>
		                    <th>#</th>
		                    <th>{{translate('Image')}}</th>
		                    <th>{{translate('Name')}}</th>
							<th data-breakpoints="lg">{{translate('Featured')}}</th>

		                    <th class="text-right">{{translate('Options')}}</th>
		                </tr>
		            </thead>
		            <tbody>
		                @foreach($principles as $key => $principle)
		                    <tr>
		                        <td>{{ ($key+1) + ($principles->currentPage() - 1)*$principles->perPage() }}</td>
		                        <td>
		                            <img src="{{ uploaded_asset($principle->image) }}" alt="{{translate('Manufacturer')}}" class="h-50px">
		                        </td>
		                        <td>{{ $principle->name }}</td>
								<td>
									<label class="aiz-switch aiz-switch-success mb-0">
										<input type="checkbox" onchange="update_featured(this)" value="{{ $principle->id }}" <?php if($principle->featured == 1) echo "checked";?>>
										<span></span>
									</label>
								</td>
		                        <td class="text-right">
									@can('edit_principle')
										<a class="btn btn-soft-primary btn-icon btn-circle btn-sm" href="{{route('principles.edit', ['id'=>$principle->id, 'lang'=>env('DEFAULT_LANGUAGE')] )}}" title="{{ translate('Edit') }}">
											<i class="las la-edit"></i>
										</a>
									@endcan
									@can('delete_principle')
										<a href="#" class="btn btn-soft-danger btn-icon btn-circle btn-sm confirm-delete" data-href="{{route('principles.destroy', $principle->id)}}" title="{{ translate('Delete') }}">
											<i class="las la-trash"></i>
										</a>
									@endcan
		                        </td>
		                    </tr>
		                @endforeach
		            </tbody>
		        </table>
		        <div class="aiz-pagination">
                	{{ $principles->appends(request()->input())->links() }}
            	</div>
		    </div>
		</div>
	</div>
	@can('add_principle')
		<div class="col-md-5">
			<div class="card">
				<div class="card-header">
					<h5 class="mb-0 h6">{{ translate('Add New Manufacturer') }}</h5>
				</div>
				<div class="card-body">
					<form action="{{ route('principles.store') }}" method="POST">
						@csrf
						<div class="form-group mb-3">
							<label for="name">{{translate('Name')}}</label>
							<input type="text" placeholder="{{translate('Name')}}" name="name" class="form-control" required>
						</div>		
						<div class="form-group mb-3">
							<label for="name">{{translate('Image')}} <small>({{ translate('120x80') }})</small></label>
							<div class="input-group" data-toggle="aizuploader" data-type="image">
								<div class="input-group-prepend">
									<div class="input-group-text bg-soft-secondary font-weight-medium">{{ translate('Browse')}}</div>
								</div>
								<div class="form-control file-amount">{{ translate('Choose File') }}</div>
								<input type="hidden" name="image" class="selected-files">
							</div>
							<div class="file-preview box sm">
							</div>
						</div>				
						<div class="form-group mb-3 text-right">
							<button type="submit" class="btn btn-primary">{{translate('Save')}}</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	@endcan
</div>

@endsection

@section('modal')
    @include('modals.delete_modal')
@endsection

@section('script')
<script type="text/javascript">
    function sort_principles(el){
        $('#sort_principles').submit();
    }
</script>
<script type="text/javascript">
        function update_featured(el){
            if(el.checked){
                var status = 1;
            }
            else{
                var status = 0;
            }
            $.post('{{ route('principles.featured') }}', {_token:'{{ csrf_token() }}', id:el.value, status:status}, function(data){
                if(data == 1){
                    AIZ.plugins.notify('success', '{{ translate('Featured Principle updated successfully') }}');
                }
                else{
                    AIZ.plugins.notify('danger', '{{ translate('Something went wrong') }}');
                }
            });
        }
    </script>
@endsection


