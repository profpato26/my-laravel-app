@extends('layouts.main')

@section('title', 'Create Ticket - SocialViralHub')

@section('content')
<div class="page-header">
    <h1>Create Support Ticket</h1>
</div>

<div class="card">
    <form method="POST" action="{{ route('support.store') }}">
        @csrf
        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" placeholder="Briefly describe your issue" required>
            <small style="color: rgba(255,255,255,0.5);">Be specific about what you need help with</small>
        </div>
        
        <div class="form-group">
            <label>Priority</label>
            <select name="priority">
                <option value="normal">Normal</option>
                <option value="high">High</option>
                <option value="urgent">Urgent</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Message</label>
            <textarea name="message" rows="8" placeholder="Describe your issue in detail..." required></textarea>
        </div>
        
        <div style="display: flex; gap: 1rem; justify-content: flex-start;">
            <button type="submit" class="btn btn-primary">Submit Ticket</button>
            <a href="{{ route('support') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection