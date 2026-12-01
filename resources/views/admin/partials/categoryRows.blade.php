@foreach($categories as $cat)
<tr class="hover:bg-gray-200 bg-gray-100 rounded transition duration-300 ease-in-out">
    <td class="px-2 py-3">{{ $cat->id }}</td>
    <td class="px-2 py-3">{{ $cat->name }}</td>
    <td class="px-2 py-3">{{ $cat->slug }}</td>
    <td class="px-2 py-3">
        @if($cat->image)
        <img src="{{ asset($cat->image) }}" alt="Image" class="w-10 h-10 rounded object-cover">
        @else
        <span class="text-gray-400">No Image</span>
        @endif
    </td>
    <td class="px-2 py-3">{{ $cat->meta_title }}</td>
    <!-- <td class="px-2 py-3">{{ $cat->meta_description }}</td> -->
    <td class="px-2 py-3">{{ $cat->meta_keywords }}</td>
    <td class="px-2 py-3">-</td>
    @if(Auth::user()->user_type == 'super_admin')
    <td class="px-2 py-3 text-right">
        <a href="{{route('super_admin.category.edit' , $cat->slug)}}" class="text-blue-600 hover:underline">Edit</a>
    </td>
    @endif
    <td class="px-2 py-3 text-right">
        @if ($cat->is_active === 1)
        <button class="px-3 py-1 text-sm font-medium text-green-700 bg-green-100 rounded hover:bg-green-200">
            Active
        </button>
        @else
        <button class="px-3 py-1 text-sm font-medium text-red-700 bg-red-100 rounded hover:bg-red-200">
            Inactive
        </button>
        @endif

    </td>
</tr>
@endforeach