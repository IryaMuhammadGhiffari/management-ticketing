import React, { useEffect, useMemo, useRef, useState } from 'react';
import * as Dialog from '@radix-ui/react-dialog';
import * as RadioGroup from '@radix-ui/react-radio-group';
import * as Select from '@radix-ui/react-select';
import { Sun, Moon, Plus, X, Download, Printer, User, Image as ImageIcon, Camera, ChevronDown, ChevronUp, Check } from 'lucide-react';

const cx = (...a) => a.filter(Boolean).join(' ');

function useTheme() {
  const getInitial = () => {
    const t = localStorage.getItem('egzy-theme');
    if (t === 'dark' || t === 'light') return t;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  };
  const [theme, setTheme] = useState(getInitial);
  useEffect(() => {
    const dark = theme === 'dark';
    document.documentElement.classList.toggle('dark', dark);
    document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
    localStorage.setItem('egzy-theme', theme);
    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', dark ? '#0A0A0A' : '#f6f7f8');
  }, [theme]);
  return { theme, toggle: () => setTheme(t => t === 'dark' ? 'light' : 'dark') };
}

function IconBtn({ onClick, label, children, className='' }) {
  return <button type="button" className={cx('egzy-btn egzy-btn--ghost egzy-btn--icon', className)} onClick={onClick} aria-label={label}>{children}</button>;
}

function StatusPill({ color, label }) {
  return <span className="egzy-status-pill" style={{ '--status-color': color }}>{label}</span>;
}

function Chip({ color, label }) {
  return <span className="egzy-chip" style={{ '--chip-color': color }}><span className="egzy-dot" style={{ '--dot': color }}></span>{label}</span>;
}

function Level({ color, label }) {
  return <span className="egzy-level" style={{ '--level-color': color }}>{label}</span>;
}

function Hero({ monthLabel, total, reduceMotion }) {
  const ref = useRef(null);
  useEffect(() => {
    const hero = ref.current;
    if (!hero || reduceMotion) return;
    let raf = 0;
    const move = (e) => {
      if (raf) return;
      raf = requestAnimationFrame(() => {
        const r = hero.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 14;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 14;
        hero.style.setProperty('--hero-mx', x.toFixed(2) + 'px');
        hero.style.setProperty('--hero-my', y.toFixed(2) + 'px');
        raf = 0;
      });
    };
    const leave = () => { hero.style.setProperty('--hero-mx','0px'); hero.style.setProperty('--hero-my','0px'); };
    hero.addEventListener('pointermove', move);
    hero.addEventListener('pointerleave', leave);
    return () => { hero.removeEventListener('pointermove', move); hero.removeEventListener('pointerleave', leave); };
  }, [reduceMotion]);
  return (
    <section className="egzy-hero" data-hero ref={ref}>
      <div className="egzy-hero__ambient" aria-hidden="true">
        <div className="egzy-hero__blob egzy-hero__blob--a"></div>
        <div className="egzy-hero__blob egzy-hero__blob--b"></div>
        <div className="egzy-hero__grid"></div>
      </div>
      <div className="egzy-hero__copy egzy-reveal">
        <p className="egzy-eyebrow">Dashboard / Tiket</p>
        <h1>Selesaikan kendala, <span className="egzy-hero__accent">pahami polanya</span></h1>
        <p className="egzy-lede">Lihat tiket yang masuk, selesaikan yang tertunda, dan temukan jenis kerusakan yang paling sering muncul setiap bulan.</p>
      </div>
      <div className="egzy-hero__meta egzy-reveal egzy-reveal--delay" aria-label="Periode aktif">
        <span className="egzy-label">Periode</span>
        <strong>{monthLabel}</strong>
        <span>{Number(total||0).toLocaleString('id-ID')} tiket tercatat</span>
      </div>
    </section>
  );
}


function FilterSelect({ name, value, options, placeholder }) {
  return (
    <Select.Root name={name} defaultValue={value}>
      <Select.Trigger className="egzy-select-trigger" aria-label={name}>
        <Select.Value placeholder={placeholder} />
        <Select.Icon className="egzy-select-icon"><ChevronDown size={14} /></Select.Icon>
      </Select.Trigger>
      <Select.Portal>
        <Select.Content className="egzy-select-content" position="popper" sideOffset={6}>
          <Select.ScrollUpButton className="egzy-select-scroll"><ChevronUp size={14} /></Select.ScrollUpButton>
          <Select.Viewport className="egzy-select-viewport">
            {options.map(opt => (
              <Select.Item key={opt.value} value={opt.value} className="egzy-select-item">
                <Select.ItemText>{opt.label}</Select.ItemText>
                <Select.ItemIndicator className="egzy-select-indicator"><Check size={14} /></Select.ItemIndicator>
              </Select.Item>
            ))}
          </Select.Viewport>
          <Select.ScrollDownButton className="egzy-select-scroll"><ChevronDown size={14} /></Select.ScrollDownButton>
        </Select.Content>
      </Select.Portal>
    </Select.Root>
  );
}

function Filters({ filters, monthOptions, serviceTypeOptions, locationOptions, statusOptions, isFiltered }) {
  const monthOpts = Object.entries(monthOptions).map(([v,l]) => ({value:v,label:l}));
  const jenisOpts = [{value:'__all__',label:'Semua jenis'}, ...Object.entries(serviceTypeOptions).map(([v,l]) => ({value:v,label:l}))];
  const lokasiOpts = [{value:'__all__',label:'Semua lokasi'}, ...locationOptions.map(l => ({value:l,label:l}))];
  const statusOpts = [{value:'__all__',label:'Semua status'}, ...Object.entries(statusOptions).map(([v,l]) => ({value:v,label:l}))];
  return (
    <form method="GET" action="/" className="egzy-filters no-print egzy-reveal-up egzy-stagger-1" aria-label="Filter tiket" onSubmit={(e)=>{
      const form = e.currentTarget;
      form.querySelectorAll('[name]').forEach(el=>{ if(el.value==='__all__') { el.disabled=true; setTimeout(()=>{ el.disabled=false; }, 0); } });
    }}>
      <label className="egzy-field">
        <span className="egzy-label">Bulan</span>
        <FilterSelect name="bulan" value={filters.bulan} options={monthOpts} placeholder="Pilih bulan" />
      </label>
      <label className="egzy-field">
        <span className="egzy-label">Jenis</span>
        <FilterSelect name="jenis" value={filters.jenis || '__all__'} options={jenisOpts} placeholder="Semua jenis" />
      </label>
      <label className="egzy-field">
        <span className="egzy-label">Lokasi</span>
        <FilterSelect name="lokasi" value={filters.lokasi || '__all__'} options={lokasiOpts} placeholder="Semua lokasi" />
      </label>
      <label className="egzy-field">
        <span className="egzy-label">Status</span>
        <FilterSelect name="status" value={filters.status || '__all__'} options={statusOpts} placeholder="Semua status" />
      </label>
      <div className="egzy-filter-actions">
        {isFiltered && <a className="egzy-btn egzy-btn--ghost egzy-btn--small" href="/">Reset</a>}
        <button className="egzy-btn egzy-btn--primary egzy-btn--small" type="submit">Terapkan</button>
      </div>
    </form>
  );
}


function useCountUp(target, duration=500) {
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const [val, setVal] = useState(reduce ? target : 0);
  useEffect(() => {
    if (reduce) { setVal(target); return; }
    let raf = 0; const start = performance.now(); const from = 0;
    const tick = (now) => {
      const p = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - p, 3);
      setVal(from + (target - from) * eased);
      if (p < 1) raf = requestAnimationFrame(tick);
    };
    raf = requestAnimationFrame(tick);
    return () => cancelAnimationFrame(raf);
  }, [target, duration, reduce]);
  return val;
}

function StatValue({ value, small }) {
  const isNum = typeof value === 'number';
  const animated = useCountUp(isNum ? value : 0, 550);
  if (!isNum) return <p className="egzy-stat__value">{value}{small ? <small>{small}</small> : null}</p>;
  const isDecimal = !Number.isInteger(value);
  const display = isDecimal ? animated.toLocaleString('id-ID',{minimumFractionDigits:1,maximumFractionDigits:1}) : Math.round(animated).toLocaleString('id-ID');
  return <p className="egzy-stat__value">{display}{small ? <small>{small}</small> : null}</p>;
}
function Stats({ summary }) {
  const avg = summary.average_completion_hours;
  const items = [
    { label:'Total tiket', value:Number(summary.total||0), note:'Semua tiket pada periode ini', glow:'rgba(255,255,255,.05)' },
    { label:'Belum selesai', value:Number(summary.open||0), note:'Baru, dikerjakan, dan menunggu', glow:'rgba(251,191,36,.11)' },
    { label:'Selesai', value:Number(summary.completed||0), note:'Tiket yang sudah ditutup', glow:'rgba(46,240,138,.12)' },
    { label:'Rata-rata waktu selesai', value: avg==null ? '—' : Number(avg), small: avg==null?null:'jam', note:'Dari laporan sampai selesai', glow:'rgba(56,189,248,.11)' },
  ];
  return (
    <section className="egzy-stats egzy-reveal-up egzy-stagger-2" aria-label="Ringkasan tiket">
      {items.map(it => (
        <article key={it.label} className="egzy-stat egzy-card" style={{ '--stat-glow': it.glow }}>
          <p className="egzy-label">{it.label}</p>
          <StatValue value={it.value} small={it.small} />
          <p className="egzy-stat__note">{it.note}</p>
        </article>
      ))}
    </section>
  );
}
function Charts({ serviceTypes, topIssues, trend }) {
  const maxType = Math.max(1, ...serviceTypes.map(t => t.count||0));
  return (
    <section className="egzy-charts egzy-reveal-up egzy-stagger-3" aria-label="Analisis tiket">
      <article className="egzy-card egzy-chart-card">
        <div className="egzy-chart-head">
          <div><p className="egzy-label">Kerusakan</p><h2>Per jenis layanan</h2></div>
          <p>Jumlah tiket pada periode dan filter yang aktif.</p>
        </div>
        <div className="egzy-bars">
          {serviceTypes.map(t => (
            <div key={t.value} className="egzy-bar">
              <div className="egzy-bar__head">
                <span className="egzy-dot" style={{ '--dot': t.color }}></span>
                <span>{t.label}</span>
                <strong>{Number(t.count||0).toLocaleString('id-ID')}</strong>
              </div>
              <div className="egzy-bar__track">
                <span className="egzy-bar__fill" style={{ '--fill': t.color, width: ((t.count||0)/maxType*100)+'%' }}></span>
              </div>
            </div>
          ))}
        </div>
      </article>
      <article className="egzy-card egzy-chart-card">
        <div className="egzy-chart-head">
          <div><p className="egzy-label">Kendala</p><h2>Terbanyak</h2></div>
          <p>Lima kendala dengan tiket terbanyak.</p>
        </div>
        {(!topIssues || topIssues.length===0) ? <div className="egzy-empty-chart">Belum ada kendala pada periode ini.</div> : (
          <ol className="egzy-issues">
            {topIssues.map((it, i) => (
              <li key={it.issue+i} className="egzy-issue">
                <span className="egzy-issue__rank">{String(i+1).padStart(2,'0')}</span>
                <span className="egzy-issue__name" title={it.issue}>{it.issue}</span>
                <span className="egzy-issue__count">{it.count}</span>
              </li>
            ))}
          </ol>
        )}
      </article>
      <TrendChart trend={trend} />
    </section>
  );
}

function TrendChart({ trend }) {
  const chartWidth=640, chartHeight=200, padX=24, padTop=20, padBottom=42;
  const plotWidth=chartWidth-padX*2, plotHeight=chartHeight-padTop-padBottom;
  const max = Math.max(1, ...trend.map(m=>m.count||0));
  const pts = trend.map((m,i)=>{
    const x = padX + (trend.length>1 ? (plotWidth*i/(trend.length-1)) : 0);
    const y = padTop + plotHeight - ((m.count||0)/max*plotHeight);
    return [Number(x.toFixed(1)), Number(y.toFixed(1))];
  });
  const polyline = pts.map(p=>p[0]+','+p[1]).join(' ');
  const area = padX+','+(padTop+plotHeight)+' '+polyline+' '+(padX+plotWidth)+','+(padTop+plotHeight);
  return (
    <article className="egzy-card egzy-chart-card egzy-chart-card--wide">
      <div className="egzy-chart-head">
        <div><p className="egzy-label">Tren</p><h2>Enam bulan terakhir</h2></div>
        <p>Jumlah tiket yang dilaporkan setiap bulan.</p>
      </div>
      <div className="egzy-trend">
        <svg className="egzy-trend__svg" viewBox={'0 0 '+chartWidth+' '+chartHeight} role="img" aria-label="Grafik tren tiket enam bulan">
          <defs>
            <linearGradient id="trend-fill" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0%" stopColor="#2EF08A" stopOpacity="0.24" />
              <stop offset="100%" stopColor="#2EF08A" stopOpacity="0" />
            </linearGradient>
          </defs>
          {[0,1,2,3].map(line => {
            const y = Number((padTop + (plotHeight/3)*line).toFixed(1));
            return <line key={line} x1={padX} y1={y} x2={padX+plotWidth} y2={y} stroke="var(--chart-grid)" strokeWidth="1" />;
          })}
          <polygon points={area} fill="url(#trend-fill)" />
          <polyline points={polyline} fill="none" stroke="#2EF08A" strokeWidth="3" strokeLinecap="round" strokeLinejoin="round" />
          {pts.map((p,i)=>(<circle key={i} cx={p[0]} cy={p[1]} r="4" fill="var(--card)" stroke="#2EF08A" strokeWidth="2.5"><title>{trend[i].label}: {trend[i].count} tiket</title></circle>))}
        </svg>
        <div className="egzy-trend__labels">
          {trend.map(m => (<div key={m.key} className="egzy-trend__label"><strong>{m.count}</strong><span>{m.label}</span></div>))}
        </div>
      </div>
    </article>
  );
}
function TicketTable({ tickets, onOpen, exportQuery }) {
  const qs = new URLSearchParams(exportQuery || {}).toString();
  return (
    <section className="egzy-card egzy-table-card egzy-reveal-up egzy-stagger-4" id="daftar-tiket" aria-labelledby="judul-daftar-tiket">
      <div className="egzy-table-head">
        <div><p className="egzy-label">Daftar tiket</p><h2 id="judul-daftar-tiket">Tiket terbaru</h2></div>
        <div className="egzy-table-actions no-print">
          <a className="egzy-btn egzy-btn--ghost egzy-btn--small" href={'/dashboard/export'+(qs?'?'+qs:'')}><Download size={16} /> Ekspor CSV</a>
          <button className="egzy-btn egzy-btn--ghost egzy-btn--small" type="button" onClick={()=>window.print()}><Printer size={16} /> Cetak</button>
        </div>
      </div>
      <div className="egzy-table-wrap">
        <table className="egzy-table">
          <thead><tr>
            <th scope="col">No. Tiket</th><th scope="col">Tanggal</th><th scope="col">Jenis</th><th scope="col">Kendala</th><th scope="col">Lokasi</th><th scope="col">Tingkat</th><th scope="col">Status</th>
          </tr></thead>
          <tbody>
            {tickets.length===0 ? (
              <tr><td colSpan="7" className="egzy-empty"><strong>Belum ada tiket pada periode ini.</strong> Coba ubah bulan atau filter.</td></tr>
            ) : tickets.map(t => (
              <tr key={t.id} data-ticket-id={t.id} tabIndex={0} role="button" aria-label={'Buka detail '+t.number+' - '+t.issue}
                onClick={()=>onOpen(t)} onKeyDown={(e)=>{ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); onOpen(t); } }}>
                <td className="egzy-table__date"><strong>{t.number}</strong></td>
                <td className="egzy-table__date">{t.date_label}</td>
                <td><Chip color={t.service_color} label={t.service_label} /></td>
                <td className="egzy-issue-cell"><strong title={t.issue}>{t.issue}</strong></td>
                <td>{t.location}</td>
                <td><Level color={t.priority_color} label={t.priority} /></td>
                <td><StatusPill color={t.status_color} label={t.status_label} /></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </section>
  );
}
function TicketDrawer({ ticket, open, onOpenChange, statusOptions, filters, csrf, updateUrlTemplate }) {
  const [status, setStatus] = useState(ticket?.status || 'baru');
  const [pic, setPic] = useState(ticket?.repair_pic || '');
  const [notes, setNotes] = useState(ticket?.notes || '');
  const [fileKey, setFileKey] = useState(0);
  const [fileError, setFileError] = useState('');
  const [comments, setComments] = useState([]);
  const [attachments, setAttachments] = useState([]);
  const [commentsLoading, setCommentsLoading] = useState(false);
  const [commentText, setCommentText] = useState('');
  const [commentSending, setCommentSending] = useState(false);
  const [commentError, setCommentError] = useState('');
  useEffect(() => {
    if (ticket) { setStatus(ticket.status || 'baru'); setPic(ticket.repair_pic || ''); setNotes(ticket.notes || ''); setFileError(''); setFileKey(k=>k+1); setCommentText(''); setCommentError(''); }
  }, [ticket]);
  useEffect(() => {
    let alive = true;
    async function load() {
      if (!open || !ticket?.id || !ticket?.external_id) { setComments([]); setAttachments([]); return; }
      setCommentsLoading(true);
      setCommentError('');
      try {
        const res = await fetch('/tickets/' + encodeURIComponent(ticket.id) + '/egzy-comments', { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        if (alive) { setComments(Array.isArray(json.comments) ? json.comments : []); setAttachments(Array.isArray(json.attachments) ? json.attachments : []); }
      } catch (e) {
        if (alive) setCommentError('Gagal memuat komentar.');
      } finally {
        if (alive) setCommentsLoading(false);
      }
    }
    load();
    return () => { alive = false; };
  }, [open, ticket?.id, ticket?.external_id]);

  async function sendComment(e) {
    e.preventDefault();
    const message = commentText.trim();
    if (!message || !ticket?.id) return;
    setCommentSending(true);
    setCommentError('');
    try {
      const res = await fetch('/tickets/' + encodeURIComponent(ticket.id) + '/egzy-comments', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ message }),
      });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.ok) {
        if (res.status === 419) throw new Error('Sesi kedaluwarsa. Muat ulang halaman lalu login lagi.');
        throw new Error(json.error || json.message || 'Gagal mengirim komentar.');
      }
      if (json.comment) setComments((prev) => [...prev, json.comment]);
      setCommentText('');
    } catch (err) {
      setCommentError(err.message || 'Gagal mengirim komentar.');
    } finally {
      setCommentSending(false);
    }
  }
  if (!ticket) return null;
  const action = (updateUrlTemplate || '').replace('__ID__', encodeURIComponent(ticket.id));
  const hasRepairPic = !!(ticket.repair_pic && String(ticket.repair_pic).trim());
  const hasRepairPhoto = !!ticket.repair_photo;
  return (
    <Dialog.Root open={open} onOpenChange={onOpenChange}>
      <Dialog.Portal>
        <Dialog.Overlay className="egzy-drawer-backdrop is-visible" />
        <Dialog.Content className="egzy-drawer is-open" aria-label="Detail tiket" style={{transform:'translateX(0)'}}>
          <div className="egzy-drawer__top">
            <div>
              <p className="egzy-label">Tiket <span>{ticket.number}</span></p>
              <Dialog.Title asChild><h2>{ticket.issue}</h2></Dialog.Title>
            </div>
            <Dialog.Close asChild>
              <button className="egzy-drawer__close" type="button" aria-label="Tutup detail"><X size={18} /></button>
            </Dialog.Close>
          </div>
          <div className="egzy-drawer__scroll">
            <div className="egzy-drawer__meta">
              <StatusPill color={ticket.status_color} label={ticket.status_label} />
              <Chip color={ticket.service_color} label={ticket.service_label} />
              <Level color={ticket.priority_color} label={ticket.priority} />
            </div>

            {ticket.photo ? (
              <div className="egzy-photo"><img src={ticket.photo} alt="Foto laporan tiket" onError={(e)=>{ e.currentTarget.parentElement.style.display='none'; }} /></div>
            ) : null}

            <section className="egzy-detail-card">
              <p className="egzy-label">Informasi tiket</p>
              <div className="egzy-detail-list">
                <div className="egzy-detail-row"><span>Lokasi</span><strong>{ticket.location || '—'}</strong></div>
                <div className="egzy-detail-row"><span>Unit</span><strong>{ticket.unit || '—'}</strong></div>
                {ticket.external_id ? <div className="egzy-detail-row"><span>Kode EGZY</span><strong>{ticket.external_id}</strong></div> : null}
                <div className="egzy-detail-row"><span>Dilaporkan</span><strong>{ticket.date_label || '—'}</strong></div>
                <div className="egzy-detail-row"><span>Pelapor</span><strong>{ticket.reporter || '—'}</strong></div>
                <div className="egzy-detail-row"><span>Kontak</span><strong>{ticket.contact ? <a href={'tel:'+ticket.contact} className="egzy-link">{ticket.contact}</a> : '—'}</strong></div>
                <div className="egzy-detail-row"><span>Email</span><strong>{ticket.reporter_email ? <a href={'mailto:'+ticket.reporter_email} className="egzy-link">{ticket.reporter_email}</a> : '—'}</strong></div>
                {(ticket.lat != null && ticket.lng != null) ? (
                  <div className="egzy-detail-row egzy-detail-row--stack">
                    <span>Titik lokasi</span>
                    <div style={{width:'100%'}}>
                      <div style={{borderRadius:12,overflow:'hidden',border:'1px solid var(--border,#2a2a2a)',aspectRatio:'16/10',background:'#111'}}>
                        <iframe
                          title="Peta lokasi tiket"
                          loading="lazy"
                          referrerPolicy="no-referrer-when-downgrade"
                          style={{width:'100%',height:'100%',border:0,display:'block'}}
                          src={'https://www.openstreetmap.org/export/embed.html?bbox=' + (Number(ticket.lng)-0.01) + '%2C' + (Number(ticket.lat)-0.01) + '%2C' + (Number(ticket.lng)+0.01) + '%2C' + (Number(ticket.lat)+0.01) + '&layer=mapnik&marker=' + Number(ticket.lat) + '%2C' + Number(ticket.lng)}
                        />
                      </div>
                      <div style={{marginTop:8,display:'flex',justifyContent:'space-between',gap:8,flexWrap:'wrap',fontSize:12}}>
                        <a href={'https://www.google.com/maps?q=' + ticket.lat + ',' + ticket.lng} target="_blank" rel="noreferrer" className="egzy-link">Buka di Google Maps</a>
                        <span style={{opacity:.7}}>{Number(ticket.lat).toFixed(5)}, {Number(ticket.lng).toFixed(5)}{ticket.akurasi_m ? ' (±' + Math.round(ticket.akurasi_m) + ' m)' : ''}</span>
                      </div>
                    </div>
                  </div>
                ) : null}
              </div>
            </section>

            <section className="egzy-detail-card">
              <p className="egzy-label">Deskripsi kendala</p>
              <p className="egzy-detail-text">{ticket.description || 'Tidak ada deskripsi.'}</p>
            </section>

            {ticket.external_id ? (
              <section className="egzy-detail-card">
                <p className="egzy-label">Lampiran pengadu (EGZY Care)</p>
                {commentsLoading ? <p className="egzy-help">Memuat lampiran...</p> : null}
                {!commentsLoading && attachments.length === 0 ? <p className="egzy-help">Tidak ada lampiran.</p> : null}
                <div style={{display:'flex',flexDirection:'column',gap:10,marginTop:8}}>
                  {attachments.map((a) => {
                    const isImage = (a.file_type || '').startsWith('image/') || /\.(jpg|jpeg|png|gif|webp)$/i.test(a.file_name || '');
                    return (
                      <div key={a.id} style={{border:'1px solid var(--border,#2a2a2a)',borderRadius:12,overflow:'hidden',background:'var(--bg-soft,rgba(255,255,255,0.03))'}}>
                        {isImage ? (
                          <a href={a.url} target="_blank" rel="noreferrer" style={{display:'block'}}>
                            <img src={a.url} alt={a.file_name || 'Lampiran'} loading="lazy" style={{display:'block',width:'100%',maxHeight:320,objectFit:'contain',background:'#111'}} />
                          </a>
                        ) : null}
                        <div style={{display:'flex',justifyContent:'space-between',gap:10,padding:'10px 12px',alignItems:'center'}}>
                          <div>
                            <div style={{fontSize:14,fontWeight:600}}>{a.file_name || 'Lampiran'}</div>
                            <div style={{fontSize:12,opacity:.7}}>{a.file_type || 'file'}{a.file_size ? ' · ' + (a.file_size/1024).toFixed(1) + ' KB' : ''}</div>
                          </div>
                          <a href={a.url} target="_blank" rel="noreferrer" className="egzy-link" style={{fontSize:12,flexShrink:0}}>Buka</a>
                        </div>
                      </div>
                    );
                  })}
                </div>
              </section>
            ) : null}

            {(hasRepairPic || hasRepairPhoto) ? (
              <section className="egzy-detail-card">
                <p className="egzy-label">Bukti perbaikan</p>
                <div className="egzy-detail-list">
                  {hasRepairPic ? <div className="egzy-detail-row"><span>PIC perbaikan</span><strong>{ticket.repair_pic}</strong></div> : null}
                  {hasRepairPhoto ? <div className="egzy-detail-row egzy-detail-row--stack"><span>Foto bukti</span><div className="egzy-repair-thumb"><img src={ticket.repair_photo} alt="Foto bukti perbaikan" /></div></div> : null}
                </div>
              </section>
            ) : null}

            {ticket.external_id ? (
              <section className="egzy-detail-card">
                <p className="egzy-label">Riwayat komunikasi (EGZY Care)</p>
                {commentsLoading ? <p className="egzy-help">Memuat komentar...</p> : null}
                {commentError ? <p className="egzy-help" role="alert" style={{color:'#f87171'}}>{commentError}</p> : null}
                {!commentsLoading && comments.length === 0 ? <p className="egzy-help">Belum ada percakapan.</p> : null}
                <div style={{display:'flex',flexDirection:'column',gap:10,marginTop:8}}>
                  {comments.map((c) => (
                    <div key={c.id} style={{padding:'10px 12px',border:'1px solid var(--border,#2a2a2a)',borderRadius:12,background:'var(--bg-soft,rgba(255,255,255,0.03))'}}>
                      <div style={{display:'flex',justifyContent:'space-between',gap:8,marginBottom:4,flexWrap:'wrap'}}>
                        <strong style={{fontSize:13}}>{c.user_name || 'Pengguna'} <span style={{opacity:.65,fontWeight:500}}>({c.user_role === 'admin' ? 'Admin' : 'Pengadu'})</span></strong>
                        <span style={{fontSize:12,opacity:.65}}>{c.created_at ? new Date(c.created_at).toLocaleString('id-ID') : ''}</span>
                      </div>
                      <p style={{margin:0,fontSize:14,lineHeight:1.6,whiteSpace:'pre-wrap'}}>{c.message}</p>
                    </div>
                  ))}
                </div>
                <form onSubmit={sendComment} style={{marginTop:12,display:'grid',gap:8}}>
                  <textarea value={commentText} onChange={(e)=>setCommentText(e.target.value)} placeholder="Tulis balasan untuk pengadu..." maxLength={2000} rows={3} style={{width:'100%',borderRadius:12,border:'1px solid var(--border,#333)',background:'transparent',color:'inherit',padding:'10px 12px',font:'inherit'}} />
                  <button className="egzy-btn egzy-btn--primary" type="submit" disabled={commentSending || !commentText.trim()}>{commentSending ? 'Mengirim...' : 'Kirim balasan'}</button>
                </form>
              </section>
            ) : null}

            <section className="egzy-detail-card egzy-detail-card--form">
              <p className="egzy-label">Update penanganan</p>
              <form method="POST" action={action} encType="multipart/form-data" className="egzy-detail-form">
                <input type="hidden" name="_token" value={csrf} />
                {['bulan','jenis','lokasi','status'].map(k => filters[k] ? <input key={k} type="hidden" name={k} value={filters[k]} /> : null)}

                <fieldset className="egzy-fieldset">
                  <legend className="egzy-label">Status</legend>
                  <RadioGroup.Root className="egzy-status-grid" name="dashboard_status" value={status} onValueChange={setStatus} required>
                    {Object.entries(statusOptions).map(([val,label]) => {
                      const colorMap = {baru:'#38BDF8',dikerjakan:'#F59E0B',menunggu:'#A78BFA',selesai:'#2EF08A'};
                      const c = colorMap[val] || '#999';
                      return (
                        <RadioGroup.Item key={val} value={val} asChild>
                          <label className="egzy-status-choice" style={{'--choice-color': c}}>
                            <span className="egzy-radio-dot" aria-hidden="true"></span>
                            <span className="egzy-dot" aria-hidden="true"></span>
                            <span>{label}</span>
                          </label>
                        </RadioGroup.Item>
                      );
                    })}
                  </RadioGroup.Root>
                </fieldset>

                <div className="egzy-field">
                  <label className="egzy-label" htmlFor="drawer-pic-perbaikan">PIC perbaikan</label>
                  <input id="drawer-pic-perbaikan" className="egzy-input" type="text" name="pic_perbaikan" maxLength={255} placeholder="Nama petugas yang memperbaiki" value={pic} onChange={e=>setPic(e.target.value)} />
                </div>

                <div className="egzy-field">
                  <label className="egzy-label" htmlFor="drawer-repair-file">Foto bukti perbaikan</label>
                  <label className="egzy-file">
                    <input
                      key={fileKey}
                      id="drawer-repair-file"
                      type="file"
                      name="foto_bukti_perbaikan"
                      accept="image/*"
                      onChange={(e) => {
                        const file = e.target.files?.[0];
                        if (file && file.size > 2 * 1024 * 1024) {
                          setFileError('Ukuran foto melebihi 2 MB. Pilih foto yang lebih kecil.');
                          setFileKey((k) => k + 1);
                          return;
                        }
                        setFileError('');
                      }}
                    />
                  </label>
                  <p className="egzy-help">JPG/PNG, maks. 2 MB. Kosongkan jika tidak ingin mengubah foto.</p>
                  {fileError ? <p className="egzy-help" role="alert" style={{ color: '#f87171' }}>{fileError}</p> : null}
                </div>

                <div className="egzy-field">
                  <label className="egzy-label" htmlFor="drawer-notes">Catatan</label>
                  <textarea id="drawer-notes" name="catatan" maxLength={5000} placeholder="Tambahkan catatan penanganan..." value={notes} onChange={e=>setNotes(e.target.value)} />
                </div>

                <button className="egzy-btn egzy-btn--primary egzy-drawer__save" type="submit">Simpan perubahan</button>
              </form>
            </section>
          </div>
        </Dialog.Content>
      </Dialog.Portal>
    </Dialog.Root>
  );
}
export default function DashboardApp({ initial }) {
  const { theme, toggle } = useTheme();
  const reduceMotion = useMemo(() => window.matchMedia('(prefers-reduced-motion: reduce)').matches, []);
  const data = initial || {};
  const filters = data.filters || {}; 
  const tickets = data.tickets || [];
  const monthOptions = data.monthOptions || {};
  const serviceTypeOptions = data.serviceTypeOptions || {};
  const statusOptions = data.statusOptions || {};
  const locationOptions = data.locationOptions || [];
  const summary = data.summary || {total:0,open:0,completed:0,average_completion_hours:null};
  const serviceTypes = data.serviceTypes || [];
  const topIssues = data.topIssues || [];
  const trend = data.trend || [];
  const csrf = data.csrf || '';
  const updateUrlTemplate = data.updateUrlTemplate || '';
  const [selected, setSelected] = useState(null);
  const [open, setOpen] = useState(false);
  const monthLabel = monthOptions[filters.bulan] || filters.bulan || '';
  const isFiltered = !!(filters.jenis || filters.lokasi || filters.status || (filters.bulan && filters.bulan !== data.currentMonth));
  const exportQuery = useMemo(() => {
    const q = {}; ['bulan','jenis','lokasi','status'].forEach(k => { if (filters[k]) q[k]=filters[k]; }); return q;
  }, [filters]);

  useEffect(() => {
    if (data.openTicketId) {
      const t = tickets.find(x => String(x.id) === String(data.openTicketId));
      if (t) { setSelected(t); setOpen(true); }
    }
  }, []); // eslint-disable-line

  useEffect(() => { document.body.classList.toggle('egzy-drawer-open', open); }, [open]);

  const onOpen = (t) => { setSelected(t); setOpen(true); };
  const onOpenChange = (v) => { setOpen(v); if(!v) setSelected(null); };

  const [toast, setToast] = useState(data.statusSaved || null);
  useEffect(() => { if (toast) { const t=setTimeout(()=>setToast(null),4500); return ()=>clearTimeout(t); } }, [toast]);

  // Auto-refresh data dashboard (semi-realtime) saat tidak sedang membuka detail tiket.
  useEffect(() => {
    const id = setInterval(() => {
      if (document.visibilityState !== 'visible') return;
      if (open) return;
      const active = document.activeElement;
      if (active && ['INPUT','SELECT','TEXTAREA'].includes(active.tagName)) return;
      window.location.reload();
    }, 30000);
    return () => clearInterval(id);
  }, [open]);

  return (
    <>
      <a className="egzy-skip-link" href="#daftar-tiket">Lewati ke daftar tiket</a>
      <header className="egzy-header no-print">
        <div className="egzy-container egzy-header__inner">
          <div className="egzy-brand" aria-label="EGZY Support Center">
            <img src={data.logoUrl || '/images/logo-egzy.png'} alt="EGZY" className="egzy-logo-img" />
            <span className="egzy-brand__dot" aria-hidden="true">●</span>
            <span className="egzy-brand__sub">SUPPORT CENTER</span>
          </div>
          <div className="egzy-header__actions">
            <IconBtn onClick={toggle} label={theme==='dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'}>
              {theme==='dark' ? <Sun size={16} /> : <Moon size={16} />}
            </IconBtn>
            {data.passwordUrl ? (
              <a href={data.passwordUrl} className="egzy-iconbtn" title="Ganti password" aria-label="Ganti password" style={{width:'auto',padding:'0 12px',fontSize:13,fontWeight:600,textDecoration:'none'}}>
                Ganti Password
              </a>
            ) : null}
            {data.logoutUrl ? (
              <form method="POST" action={data.logoutUrl} style={{margin:0}}>
                <input type="hidden" name="_token" value={data.csrf} />
                <button type="submit" className="egzy-iconbtn" title="Keluar" aria-label="Keluar" style={{width:'auto',padding:'0 12px',fontSize:13,fontWeight:600}}>
                  Keluar
                </button>
              </form>
            ) : null}
          </div>
        </div>
      </header>
      <main className="egzy-main">
        <div className="egzy-container">
          <Hero monthLabel={monthLabel} total={summary.total} reduceMotion={reduceMotion} />
          <Filters filters={filters} monthOptions={monthOptions} serviceTypeOptions={serviceTypeOptions} locationOptions={locationOptions} statusOptions={statusOptions} isFiltered={isFiltered} />
          <Stats summary={summary} />
          <Charts serviceTypes={serviceTypes} topIssues={topIssues} trend={trend} />
          <TicketTable tickets={tickets} onOpen={onOpen} exportQuery={exportQuery} />
        </div>
      </main>
      <TicketDrawer ticket={selected} open={open} onOpenChange={onOpenChange} statusOptions={statusOptions} filters={filters} csrf={csrf} updateUrlTemplate={updateUrlTemplate} />
      {toast ? <div className="egzy-toast" role="status">{toast}</div> : null}
    </>
  );
}
