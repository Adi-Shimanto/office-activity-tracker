<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Office Activity Tracker</title>
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://wallpapers.com/images/hd/the-office-background-u1jspctw6whjie4h.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .container {
            text-align: center;
            background: rgba(0, 0, 0, 0.4);
            padding: 50px 80px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }
        h1 {
            margin-bottom: 40px;
            font-size: 3rem;
            font-weight: 700;
        }
        .btn {
            background: #5a4bcf;
            border: none;
            padding: 20px 50px;
            margin: 20px;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: #4835a8;
        }
        .icons {
            display: flex;
            justify-content: center;
            gap: 60px;
        }
        .icon-text {
            margin-top: 15px;
            font-weight: 500;
            font-size: 1.2rem;
        }
        .search-bar {
            width: 80%;
            max-width: 400px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            color: #333;
            background-color: white;
            margin-bottom: 20px;
        }
        .search-bar:focus {
            outline: none;
            border-color: #5a4bcf;
            box-shadow: 0 0 5px rgba(90, 75, 207, 0.5);
        }
        .select2-container .select2-selection--single {
            height: 42px !important;
            border: 1px solid #ccc !important;
            border-radius: 5px !important;
            background-color: white !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #333 !important;
            line-height: 42px !important;
            padding-left: 10px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
            top: 2px !important;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <h1>Welcome to Office Activity Tracker</h1>
        
        <div class="relative">
            <select class="search-bar" name="query" id="employee-search">
                <option value="">Search by Name, Employee ID, or Position</option>
            </select>
            <button type="submit" class="absolute right-4 top-2 bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700" onclick="submitSearch()">Search</button>
        </div>

        @if(isset($message))
            <p class="text-red-600 mt-2">{{ $message }}</p>
        @endif

        <div class="icons">
            <a href="{{ route('register') }}" class="btn">
                📝<br />
                <span class="icon-text">Employee Registration</span>
            </a>
            <a href="{{ route('login') }}" class="btn">
                🔐<br />
                <span class="icon-text">Login</span>
            </a>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#employee-search').select2({
                ajax: {
                    url: "{{ route('search.employee.suggestions') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term,
                            _token: "{{ csrf_token() }}"
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    id: item.id, // Ensure this is the database ID
                                    text: item.name + ' (' + item.employee_id + ') - ' + item.position
                                };
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                placeholder: "Search by Name, Employee ID, or Position",
                allowClear: true
            });

            function submitSearch() {
                var query = $('#employee-search').val();
                if (query) {
                    window.location.href = "{{ route('search.employee') }}?query=" + encodeURIComponent(query);
                }
            }

            $('#employee-search').on('select2:select', function() {
                submitSearch();
            });
        });
    </script>
</body>
</html>