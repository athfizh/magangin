<div style="
    background: {{ $role_config['bg_color'] }};
    border: 1px solid {{ $role_config['border_color'] }};
    border-radius: 14px;
    padding: 1.25rem 1.75rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 0.5rem;
">
    {{-- Role indicator dot --}}
    <div style="
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: {{ $role_config['badge_color'] }};
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    ">
        👤
    </div>

    <div>
        <div style="
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: {{ $role_config['text_color'] }};
            margin-bottom: 0.2rem;
        ">
            Anda login sebagai {{ $role_config['label'] }}
        </div>
        <div style="
            font-size: 1.1rem;
            font-weight: 700;
            color: #1F2937;
        ">
            {{ $display_name }}
        </div>
    </div>

    {{-- Badge --}}
    <div style="
        margin-left: auto;
        background: {{ $role_config['badge_color'] }};
        color: #fff;
        padding: 0.3rem 0.9rem;
        border-radius: 100px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        flex-shrink: 0;
    ">
        {{ $role_config['label'] }}
    </div>
</div>
