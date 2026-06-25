<div class="responsiv">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Short URL</th>
                                <th scope="col">Long URL</th>
                                <th scope="col">Hits</th>
                                @if(auth()->user()->isAdmin())
                                    <th scope="col">User</th>
                                @endif
                                <th scope="col">Created On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shortUrls as $shortUrl)
                                <tr>
                                    <td> <a href="{{ url('/s/'.$shortUrl->code) }}" target="_blank"
                                         class="text-indigo-600 hover:underline">{{ url('/s/'.$shortUrl->code) }}</a></td>
                                    <td>{{ $shortUrl->long_url }}</td>
                                    <td>{{ $shortUrl->hits ?? 0 }}</td>
                                    @if(auth()->user()->isAdmin())
                                    <td>
                                        {{ $shortUrl->user?->name ?? 0 }}
                                    </td>
                                    @endif
                                    <td>{{ $shortUrl->created_at->format('d M \'y') }}</td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>