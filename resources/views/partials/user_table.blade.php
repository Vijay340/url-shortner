 <div class="responsiv">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Total Generated Urls</th>
                                        <th scope="col">Total Url Hits</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    @foreach ($teamMembers as $teamMember)
                                        <tr>
                                            <td>{{ $teamMember->name }}</td>
                                            <td>{{ $teamMember->email }}</td>
                                            <td>{{ $teamMember->role }}</td>
                                            <td>{{ $teamMember->short_urls_count }}</td>
                                            <td>{{ $teamMember->short_urls_sum_hits ?? 0 }}</td>
                                        </tr>
                                    @endforeach
                                  
                                </tbody>
                            </table>
                           
                        </div>