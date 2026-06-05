@extends('layouts.back')

@section('content')
    <h1>ایجاد تنظیم</h1>

    <form action="{{ route('admin.settings.store') }}" method="POST">
        @csrf
        <div class="card">
            <h5 class="card-header">تنظیم جدید</h5>
            <div class="card-body">
                
                <div class="row">
                    
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">
                                <strong>
                                    نام انگلیسی
                                    <span class="text-danger">*</span>
                                </strong>
                            </label>
                            <div>
                                <input class="form-control" type="text" name="name" placeholder="مثال: ads.cost-liftup">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">
                                <strong>
                                    برچسب (label)
                                    <span class="text-danger">*</span>
                                </strong>
                            </label>
                            <div>
                                <input class="form-control" type="text" name="label" placeholder="مثال: هزینه آگهی">
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="row">
                    
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">
                                <strong>
                                    توضیحات
                                    <span class="text-danger">*</span>
                                </strong>
                            </label>
                            <div>
                                <input class="form-control" type="text" name="description" placeholder="مثال: هزینه آگهی ویژه">
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">
                                <strong>
                                    نوع ورودی (input type)
                                    <span class="text-danger">*</span>
                                </strong>
                            </label>
                            <div>
                                <select class="form-control" name="type">
                                    <option value="text">text</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="row">
                    
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label class="col-form-label">
                                <strong>
                                    مقدار
                                    <span class="text-danger">*</span>
                                </strong>
                            </label>
                            <div>
                                <input class="form-control" type="text" name="value">
                            </div>
                        </div>
                    </div>
                    
                </div>
                
            </div>
            <div class="card-footer">
                <div class="row no-gutters form-buttons">
                    @can('update', 'App\Setting')
                        <div class="col-xl-2 col-lg-2 col-md-3 col-sm-6 col-12">
                            <button class="btn btn-primary" type="submit" name="save" value="apply">
                                <i class="fa fa-save"></i> @lang('Save')</button>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </form>
@endsection