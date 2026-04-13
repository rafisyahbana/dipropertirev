<div class="property-card" style="box-shadow:0 2px 8px rgba(0,0,0,0.06); border-radius:12px; display:flex; flex-direction:column; overflow:hidden; background:white; position:relative; min-height: 400px; border:1px solid #e2e8f0; transition:all 0.3s; cursor:pointer;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 24px rgba(0,0,0,0.1)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.06)';">
    <a href="{{ route('properties.show', $property->slug) }}" style="position:relative; display:block; height:220px;">
        <img src="{{ $property->main_image_url }}" alt="{{ $property->title }}" loading="lazy" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=500&q=70'">
        
        @if($property->is_featured)
        <div style="position:absolute; top:12px; left:12px; background:#f59e0b; color:white; font-size:0.7rem; font-weight:700; padding:4px 8px; border-radius:4px; display:inline-flex; align-items:center; gap:4px; letter-spacing:0.5px; z-index:2;">
            <i class="fas fa-crown" style="font-size:0.65rem;"></i> PRIORITY LISTING
        </div>
        @endif
        <div style="position:absolute; top:12px; right:12px; color:white; font-size:1.2rem; filter:drop-shadow(0 2px 4px rgba(0,0,0,0.5)); z-index:2;">
            <i class="far fa-heart"></i>
        </div>
        
        <div style="position:absolute; bottom:12px; left:12px; background:rgba(15,23,42,0.8); color:white; font-size:0.75rem; font-weight:600; padding:4px 10px; border-radius:12px; z-index:2;">
            {{ ucfirst($property->type) }}
        </div>
        
        <div style="position:absolute; bottom:12px; right:12px; background:rgba(15,23,42,0.8); color:white; font-size:0.75rem; font-weight:500; padding:4px 8px; border-radius:12px; display:flex; align-items:center; gap:4px; z-index:2;">
            <i class="far fa-images"></i> {{ rand(3,8) }}
        </div>
    </a>
    
    <div style="padding:1.4rem 1.2rem 1.2rem; flex:1; display:flex; flex-direction:column; position:relative;">
        <div style="font-family:'DM Sans', sans-serif; font-size:1.3rem; font-weight:700; color:#0f172a; margin-bottom:0.6rem;">
            {{ $property->formatted_price }}
            @if($property->price_period)
            <span style="font-size:0.85rem;font-weight:500;color:#64748b;"> / {{ $property->price_period }}</span>
            @endif
        </div>
        
        <h3 style="font-family:'DM Sans', sans-serif; font-size:0.95rem; font-weight:500; color:#334155; margin-bottom:0.3rem; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
            <a href="{{ route('properties.show', $property->slug) }}" style="text-decoration:none;color:inherit;">
                {{ $property->title }}
            </a>
        </h3>
        
        <div style="font-family:'DM Sans', sans-serif; font-size:0.85rem; color:#64748b; margin-bottom:1rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
            {{ $property->city }}{{ $property->province ? ', '.$property->province : '' }}
        </div>
        
        <div style="display:flex; align-items:center; gap:1rem; font-family:'DM Sans', sans-serif; font-size:0.8rem; color:#475569; margin-top:auto;">
            @if($property->bedrooms)
            <div style="display:flex; align-items:center; gap:0.3rem;"><i class="fas fa-bed" style="color:#94a3b8;"></i> {{ $property->bedrooms }}</div>
            @endif
            @if($property->bathrooms)
            <div style="display:flex; align-items:center; gap:0.3rem;"><i class="fas fa-bath" style="color:#94a3b8;"></i> {{ $property->bathrooms }}</div>
            @endif
            @if($property->land_area)
            <div>LT {{ number_format($property->land_area, 0) }}m²</div>
            @endif
            @if($property->building_area)
            <div>LB {{ number_format($property->building_area, 0) }}m²</div>
            @endif
        </div>
    </div>
    
    <div style="padding:0.8rem 1.2rem; border-top:1px solid #f1f5f9; font-size:0.75rem; color:#3b82f6; font-style:italic; font-family:'DM Sans', sans-serif;">
        Diperbarui {{ rand(2,8) }} hari yang lalu
    </div>
</div>
