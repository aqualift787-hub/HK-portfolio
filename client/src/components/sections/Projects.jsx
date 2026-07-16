import { useEffect, useRef, useState } from 'react'
import { motion, useInView } from 'framer-motion'
import { ExternalLink } from 'lucide-react'
import { usePortfolioStore } from '../../store/portfolioStore'

const FILTERS = ['All', 'ecommerce', 'saas', 'construction', 'logistics', 'marketing', 'other']

function getBadgeMeta(type) {
  switch (type) {
    case 'live': return { label: 'LIVE', color: '#22C55E', bg: 'rgba(34,197,94,.15)', border: 'rgba(34,197,94,.3)' }
    case 'source': return { label: 'SOURCE', color: '#FB923C', bg: 'rgba(251,146,60,.15)', border: 'rgba(251,146,60,.3)' }
    case 'case-study': return { label: 'CASE STUDY', color: '#818CF8', bg: 'rgba(99,102,241,.15)', border: 'rgba(99,102,241,.3)' }
    default: return { label: 'PROJECT', color: '#64748B', bg: 'rgba(255,255,255,.05)', border: 'rgba(255,255,255,.08)' }
  }
}

function getCategoryLabel(category) {
  return (category || 'other').replace(/(^\w|[-_]\w)/g, (m) => m.replace(/[-_]/, '').toUpperCase())
}

function ProjectCard({ project, index }) {
  const ref = useRef(null)
  const inView = useInView(ref, { once: true, margin: '-40px' })
  const [hovered, setHovered] = useState(false)
  const badge = getBadgeMeta(project.type)
  const emoji = project.category === 'construction' ? '🏗️' : project.category === 'logistics' ? '🚛' : project.category === 'saas' ? '🌐' : '💻'
  const thumbBg = project.category === 'construction'
    ? 'linear-gradient(135deg,rgba(251,146,60,.12),rgba(251,191,36,.05))'
    : project.category === 'logistics'
      ? 'linear-gradient(135deg,rgba(99,102,241,.14),rgba(34,211,238,.05))'
      : 'linear-gradient(135deg,rgba(34,211,238,.15),rgba(99,102,241,.06))'

  return (
    <motion.div
      ref={ref}
      initial={{ opacity: 0, y: 24 }}
      animate={inView ? { opacity: 1, y: 0 } : {}}
      transition={{ duration: 0.5, delay: index * 0.1, ease: 'easeOut' }}
      onMouseEnter={() => setHovered(true)}
      onMouseLeave={() => setHovered(false)}
      className="rounded-2xl overflow-hidden cursor-pointer"
      style={{
        background: '#0D1117',
        border: `1px solid ${hovered ? 'rgba(255,255,255,.16)' : 'rgba(255,255,255,.08)'}`,
        transform: hovered ? 'translateY(-4px)' : 'translateY(0)',
        boxShadow: hovered ? '0 20px 50px rgba(0,0,0,.4)' : 'none',
        transition: 'all 0.2s ease',
      }}
    >
      {/* Thumbnail */}
      <div
        className="flex items-center justify-center relative overflow-hidden"
        style={{ height: 110, background: project.thumbBg }}
      >
        <span style={{ fontSize: 36 }}>{emoji}</span>
        <div
          className="absolute top-2.5 right-3 text-[9px] font-bold px-2 py-0.5 rounded-full"
          style={{
            color: badge.color,
            background: badge.bg,
            border: `1px solid ${badge.border}`,
          }}
        >
          {badge.label}
        </div>
        {project.featured && (
          <div className="absolute top-2.5 left-3 text-[9px] font-bold px-2 py-0.5 rounded-full"
            style={{ color: '#6366F1', background: 'rgba(99,102,241,.15)', border: '1px solid rgba(99,102,241,.3)' }}>
            FEATURED
          </div>
        )}
      </div>

      {/* Body */}
      <div className="p-4">
        <div className="font-mono text-[10px] text-[#6366F1] uppercase tracking-[1px] mb-1.5 font-medium">
          {getCategoryLabel(project.category)}
        </div>
        <div className="font-display font-semibold text-[15px] mb-2">{project.title}</div>
        <p className="text-[12px] text-[#475569] leading-relaxed mb-3">{project.shortDescription || project.description}</p>
        <div className="flex flex-wrap gap-1.5 mb-3">
          {(project.techStack || []).map(t => (
            <span key={t} className="font-mono text-[10px] px-2 py-0.5 rounded-[6px] text-[#64748B]"
              style={{ background: 'rgba(255,255,255,.05)', border: '1px solid rgba(255,255,255,.09)' }}>
              {t}
            </span>
          ))}
        </div>
        {project.liveUrl && (
          <a
            href={project.liveUrl}
            target="_blank"
            rel="noopener noreferrer"
            className="inline-flex items-center gap-1.5 text-[12px] text-[#22D3EE] font-medium hover:underline"
            onClick={e => e.stopPropagation()}
          >
            {project.liveUrl.replace(/^https?:\/\//i, '')}
            <ExternalLink size={11} />
          </a>
        )}
      </div>
    </motion.div>
  )
}

export default function Projects() {
  const { projects, fetchProjects } = usePortfolioStore()
  const [filter, setFilter] = useState('All')
  useEffect(() => { fetchProjects({ status: 'published' }) }, [fetchProjects])
  const visibleProjects = Array.isArray(projects) ? projects : []
  const filtered = filter === 'All' ? visibleProjects : visibleProjects.filter(p => (p.category || 'other').toLowerCase() === filter.toLowerCase())

  return (
    <section id="projects" className="py-16 px-6" style={{ background: '#07090F' }}>
      <div className="max-w-6xl mx-auto">
        <div className="section-label">// portfolio</div>
        <h2 className="font-display font-bold text-3xl mb-3">Products I've built & grown.</h2>
        <p className="text-[#64748B] text-sm mb-7 max-w-lg leading-relaxed">
          From e-commerce stores to logistics platforms — each project is a live proof of strategy, design, and execution.
        </p>

        {/* Filter chips */}
        <div className="flex flex-wrap gap-2 mb-8">
          {FILTERS.map(f => (
            <button
              key={f}
              onClick={() => setFilter(f)}
              className="px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-200"
              style={
                filter === f
                  ? { background: '#6366F1', color: '#fff' }
                  : { background: 'rgba(255,255,255,.04)', color: '#64748B', border: '1px solid rgba(255,255,255,.08)' }
              }
            >
              {f === 'All' ? f : getCategoryLabel(f)}
            </button>
          ))}
        </div>

        {/* Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          {filtered.map((p, i) => (
            <ProjectCard key={p._id || p.id || p.slug} project={p} index={i} />
          ))}
        </div>
      </div>
    </section>
  )
}
