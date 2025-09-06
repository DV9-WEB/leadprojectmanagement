@if(count($updateArray) > 0 && in_array('admin', user_roles()))
    <div class="row pt-2 d-none d-md-block">
        <div class="col-md-12">
            <x-alert type="danger">
                <div class="d-flex justify-content-between">
                    <div class="align-self-center">
                        
                    </div>
                    
                </div>
            </x-alert>
        </div>
    </div>
@endif
