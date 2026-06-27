@extends('layouts.app')

@section('content')

<div class="container mx-auto px-8 py-8">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold">
                My Documents
            </h1>

            <p class="text-gray-500">
                Upload files for AI summarization and quiz generation.
            </p>

        </div>

        <a href="{{ route('documents.create') }}"
           class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">

            Upload Document

        </a>

    </div>


    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-4 rounded mb-5">

            {{ session('success') }}

        </div>

    @endif


    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">Title</th>

                    <th class="p-4">Type</th>

                    <th class="p-4">Status</th>

                    <th class="p-4">AI</th>

                    <th class="p-4">Summary</th>

                    <th class="p-4">Uploaded</th>

                    <th class="p-4">Actions</th>

                </tr>

            </thead>

            <tbody>

                @forelse($documents as $document)

                <tr class="border-b">

                    <td class="p-4 font-medium">

                        {{ $document->title }}

                    </td>

                    <td class="text-center">

                        {{ strtoupper($document->file_type) }}

                    </td>

                    <td class="text-center">

                        @if($document->status=="processing")

                            <span class="text-yellow-600 font-semibold">
                                Processing
                            </span>

                        @elseif($document->status=="completed")

                            <span class="text-green-600 font-semibold">
                                Completed
                            </span>

                        @else

                            <span class="text-red-600 font-semibold">
                                Failed
                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        {{ ucfirst($document->ai_status) }}

                    </td>

                    <td class="text-center">

                        @if($document->summary)

                            ✅ Ready

                        @else

                            ⏳ Waiting

                        @endif

                    </td>

                    <td class="text-center">

                        {{ $document->created_at->diffForHumans() }}

                    </td>

                    <td class="text-center">

                        <a href="{{ route('documents.show',$document) }}"
                           class="text-blue-600">

                            View

                        </a>

                        |

                        <a href="{{ route('documents.edit',$document) }}"
                           class="text-yellow-600">

                            Edit

                        </a>

                        |

                        <form
                            action="{{ route('documents.destroy',$document) }}"
                            method="POST"
                            class="inline">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7"
                        class="text-center p-10 text-gray-400">

                        No uploaded documents yet.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection