@extends('layouts.admin')

@section('title', 'Appearance Settings')

@section('content')
<div class="card">
    <div class="card-header">
        <i class="fas fa-palette"></i> Color Theme
    </div>
    <div class="card-body">
        <form action="{{ route('admin.settings.appearance.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="form-group">
                    <label>Primary Color</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="color-preview" style="background: {{ $settings['primary_color'] ?? '#000000' }};" onclick="this.nextElementSibling.click()"></div>
                        <input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#000000' }}" onchange="this.previousElementSibling.style.background=this.value">
                    </div>
                </div>
                <div class="form-group">
                    <label>Secondary Color</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="color-preview" style="background: {{ $settings['secondary_color'] ?? '#ffffff' }};" onclick="this.nextElementSibling.click()"></div>
                        <input type="color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#ffffff' }}" onchange="this.previousElementSibling.style.background=this.value">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="form-group">
                    <label>Background Color</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="color-preview" style="background: {{ $settings['background_color'] ?? '#f5f0e8' }};" onclick="this.nextElementSibling.click()"></div>
                        <input type="color" name="background_color" value="{{ $settings['background_color'] ?? '#f5f0e8' }}" onchange="this.previousElementSibling.style.background=this.value">
                    </div>
                </div>
                <div class="form-group">
                    <label>Sidebar Color</label>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div class="color-preview" style="background: {{ $settings['sidebar_color'] ?? '#e8ddd0' }};" onclick="this.nextElementSibling.click()"></div>
                        <input type="color" name="sidebar_color" value="{{ $settings['sidebar_color'] ?? '#e8ddd0' }}" onchange="this.previousElementSibling.style.background=this.value">
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Card Background Color</label>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div class="color-preview" style="background: {{ $settings['card_color'] ?? '#ffffff' }};" onclick="this.nextElementSibling.click()"></div>
                    <input type="color" name="card_color" value="{{ $settings['card_color'] ?? '#ffffff' }}" onchange="this.previousElementSibling.style.background=this.value">
                </div>
            </div>
            
            <button type="submit" class="btn-primary">Apply Changes</button>
            <a href="{{ route('admin.settings.appearance') }}" class="btn-secondary" style="margin-left: 10px;">Reset to Default</a>
        </form>
    </div>
</div>
@endsection