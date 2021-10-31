@if (isset($num_pages))
    <div class="div_center">
        <div>
            @if ($num_pages > 1)
                <td><a href="page=1?{{ isset($name) ? 'name=' . $name : '' }}">第一頁</a></td>
                <td><a href="page={{ ($num_pages-1) }}?{{ isset($name) ? 'name=' . $name : '' }}">上一頁</a></td>
            @endif
            @if ($num_pages < $total_pages)
                <td><a href="page={{ ($num_pages+1) }}?{{ isset($name) ? 'name=' . $name : '' }}">下一頁</a></td>
                <td><a href="page={{ $total_pages }}?{{ isset($name) ? 'name=' . $name : '' }}">最後頁</a></td>
            @endif
        </div>
        <div>
            頁數：
            @for ($i = 1; $i <= $total_pages; $i++)
                @if ($i == $num_pages)
                    {{ $i . " " }}
                @else
                    <a href="page={{ $i }}?{{ isset($name) ? 'name=' . $name : '' }}">{{ $i }}</a>
                @endif
            @endfor
        </div>
    </div>
@endif
