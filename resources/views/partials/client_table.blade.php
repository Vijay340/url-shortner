<div class="responsiv">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Users</th>
                                        <th scope="col">Total Generated Url</th>
                                        <th scope="col">Total Url Hits</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    @foreach ($companies as $company)
                                        <tr>
                                            <td>{{ $company->name }}</td>
                                            <td>{{ $company->email }}</td>
                                            <td>{{ $company->users_count }}</td>
                                            <td>{{ $company->short_urls_count }}</td>
                                            <td>{{ $company->short_urls_sum_hits ?? 0 }}</td>
                                        </tr>
                                    @endforeach
                                  
                                </tbody>
                            </table>
                        </div>