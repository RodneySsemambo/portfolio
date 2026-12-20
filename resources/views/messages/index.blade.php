<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message inbox</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; padding: 2rem 1rem; background: #0a0a0f; color: #f0f0f5; font: 16px Arial, sans-serif; }
        main { width: min(100%, 900px); margin: 0 auto; }
        header { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 2rem; }
        h1 { margin-bottom: .4rem; }
        .muted { color: #a4a4b5; }
        .message { margin-bottom: 1rem; padding: 1.25rem; background: #13131a; border: 1px solid rgba(255,255,255,.1); border-radius: .8rem; overflow-wrap: anywhere; }
        .message h2 { margin: 0 0 .5rem; font-size: 1.1rem; }
        .message p { white-space: pre-wrap; }
        .message-meta { display: flex; flex-wrap: wrap; gap: .5rem 1rem; }
        .badge { padding: .2rem .55rem; border-radius: 99px; background: #25466d; color: #b7d6ff; font-size: .8rem; }
        a { color: #8dbdff; }
        button { padding: .6rem .9rem; border: 1px solid #4f9cf9; border-radius: .5rem; background: transparent; color: #f0f0f5; cursor: pointer; }
        @media (max-width: 520px) { header { align-items: flex-start; flex-direction: column; } }
    </style>
</head>
<body>
    <main>
        <header>
            <div>
                <h1>Contact messages</h1>
                <p class="muted">Newest messages appear first.</p>
            </div>
            <form action="{{ route('messages.logout') }}" method="POST">
                @csrf
                <button type="submit">Lock inbox</button>
            </form>
        </header>

        @forelse ($messages as $message)
            <article class="message">
                <h2>{{ trim($message->first_name.' '.($message->last_name ?? '')) }}</h2>
                @if ($message->subject)
                    <p class="muted">{{ $message->subject }}</p>
                @endif
                <div class="message-meta muted">
                    @if ($message->phone)
                        <a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>
                    @endif
                    @if ($message->email)
                        <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                    @endif
                    <time datetime="{{ $message->created_at }}">{{ \Illuminate\Support\Carbon::parse($message->created_at)->format('M j, Y g:i A') }}</time>
                    @if (!$message->read)
                        <span class="badge">New</span>
                    @endif
                </div>
                <p>{{ $message->message }}</p>
            </article>
        @empty
            <p class="muted">No saved messages. New contact form submissions are emailed directly and are not stored here.</p>
        @endforelse

        {{ $messages->links() }}
    </main>
</body>
</html>
