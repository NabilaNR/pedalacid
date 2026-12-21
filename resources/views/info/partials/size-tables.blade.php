<h3>Tops: jerseys, jackets, base layers</h3>
<div class="tw"><table class="tb"><thead><tr><th>Size</th><th>Chest (cm)</th><th>Waist (cm)</th><th>Height (cm)</th></tr></thead><tbody>
@foreach ([['XS', '82–87', '68–73', '160–167'], ['S', '87–92', '73–78', '165–172'], ['M', '92–97', '78–83', '170–177'], ['L', '97–102', '83–88', '175–182'], ['XL', '102–108', '88–94', '180–187'], ['XXL', '108–114', '94–100', '185–192']] as $r)<tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>@endforeach
</tbody></table></div>
<h3>Bib shorts and tights</h3>
<div class="tw"><table class="tb"><thead><tr><th>Size</th><th>Waist (cm)</th><th>Hips (cm)</th><th>Inseam (cm)</th></tr></thead><tbody>
@foreach ([['XS', '66–71', '82–87', '74–77'], ['S', '71–76', '87–92', '76–79'], ['M', '76–81', '92–97', '78–81'], ['L', '81–86', '97–102', '80–83'], ['XL', '86–92', '102–108', '82–85'], ['XXL', '92–98', '108–114', '84–87']] as $r)<tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>@endforeach
</tbody></table></div>
<p class="note">Women's cuts run about 4 cm narrower at the chest and waist for the same letter size. Between sizes? Size up for a relaxed fit, down for race fit.</p>
