Someone registered on the website.

Name: {!! $member->name !!}
Email: {!! $member->email !!}
Phone: {!! $member->phone !!}
Skill level: {!! $member->skill_level !!}
Likes to play: {!! implode(', ', $member->preferred_times ?? []) !!}
Member number: {!! $member->member_no !!}

Approve it here: {!! route('admin.members', ['status' => 'pending']) !!}
