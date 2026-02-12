<div>
    @php
        $songs = $getRecord()->songs()->with('artist')->get();
    @endphp
    @if($songs->count() > 0)
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <th style="padding: 8px 12px; text-align: left; font-size: 13px; color: #9ca3af;">#</th>
                    <th style="padding: 8px 12px; text-align: left; font-size: 13px; color: #9ca3af;">Title</th>
                    <th style="padding: 8px 12px; text-align: left; font-size: 13px; color: #9ca3af;">Artist</th>
                    <th style="padding: 8px 12px; text-align: left; font-size: 13px; color: #9ca3af;">Duration</th>
                    <th style="padding: 8px 12px; text-align: left; font-size: 13px; color: #9ca3af;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($songs as $index => $song)
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 8px 12px; font-size: 13px;">{{ $index + 1 }}</td>
                    <td style="padding: 8px 12px; font-size: 13px;">{{ $song->title }}</td>
                    <td style="padding: 8px 12px; font-size: 13px;">{{ $song->artist?->artist_name ?? 'N/A' }}</td>
                    <td style="padding: 8px 12px; font-size: 13px;">{{ $song->getRawOriginal('duration') ?? '00:00:00' }}</td>
                    <td style="padding: 8px 12px; font-size: 13px;">
                        @if($song->approval_status === 'approved')
                            <span style="background: rgba(16,185,129,0.15); color: #10b981; padding: 2px 8px; border-radius: 4px; font-size: 12px;">Approved</span>
                        @elseif($song->approval_status === 'pending')
                            <span style="background: rgba(245,158,11,0.15); color: #f59e0b; padding: 2px 8px; border-radius: 4px; font-size: 12px;">Pending</span>
                        @else
                            <span style="background: rgba(239,68,68,0.15); color: #ef4444; padding: 2px 8px; border-radius: 4px; font-size: 12px;">Rejected</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="color: #9ca3af; padding: 12px;">No songs in this album.</p>
    @endif
</div>
