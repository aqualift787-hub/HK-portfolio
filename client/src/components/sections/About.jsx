import { useEffect, useRef } from 'react'
import { motion, useInView } from 'framer-motion'
import { MapPin, Mail, ExternalLink, BookOpen } from 'lucide-react'
import { usePortfolioStore } from '../../store/portfolioStore'

const FALLBACK_STATS = [
  { label: 'Monthly Ad Budget', value: '$50K', suffix: '/mo' },
  { label: 'ACoS Reduction',    value: '40%',  suffix: '' },
  { label: 'PPC Accounts',      value: '15+',  suffix: '' },
  { label: 'First-Month Sales', value: '£10K+',suffix: '' },
]

function formatLinkedIn(value) {
  if (!value) return 'linkedin.com/in/hammad-alikhan…'
  return value.replace(/^https?:\/\//i, '').replace(/^www\./i, '')
}

export default function About() {
  const ref    = useRef(null)
  const inView = useInView(ref, { once: true, margin: '-60px' })
  const { about, fetchAbout } = usePortfolioStore()

  useEffect(() => { fetchAbout() }, [fetchAbout])

  const data = about || {}
  const name = data.name || 'Hammad Ali'
  const headline = data.headline || 'Entrepreneur & Tech Founder'
  const bio = data.bio || 'I help Amazon sellers eliminate wasted ad spend and scale profitably.'
  const location = data.location || 'Multan, Punjab, Pakistan'
  const email = data.email || 'hammadalikhan6455@gmail.com'
  const linkedin = data.linkedin || 'https://www.linkedin.com/in/hammad-alikhan-b313692bb'
  const availability = String(data.availability || 'available').toLowerCase()
  const availabilityLabel = availability === 'busy'
    ? 'Busy right now'
    : availability === 'unavailable'
      ? 'Unavailable for work'
      : 'Available for work'
  const availabilityMeta = availability === 'busy'
    ? { color: '#F59E0B', bg: 'rgba(245,158,11,.12)', border: '1px solid rgba(245,158,11,.25)' }
    : availability === 'unavailable'
      ? { color: '#EF4444', bg: 'rgba(239,68,68,.12)', border: '1px solid rgba(239,68,68,.25)' }
      : { color: '#22C55E', bg: 'rgba(34,197,94,.12)', border: '1px solid rgba(34,197,94,.25)' }
  const stats = Array.isArray(data.stats) && data.stats.length ? data.stats : FALLBACK_STATS
  const info = [
    { Icon: MapPin, label: 'Location', value: location, href: null },
    { Icon: Mail, label: 'Email', value: email, href: `mailto:${email}` },
    { Icon: ExternalLink, label: 'LinkedIn', value: formatLinkedIn(linkedin), href: linkedin },
    { Icon: BookOpen, label: 'Degree', value: 'BS Computer Science · GCU Faisalabad', href: null },
  ]

  return (
    <section id="about" className="py-16 px-6" style={{ background: '#0A0D16' }}>
      <div className="max-w-6xl mx-auto" ref={ref}>
        <motion.div
          initial={{ opacity: 0, y: 20 }}
          animate={inView ? { opacity: 1, y: 0 } : {}}
          transition={{ duration: 0.55 }}
        >
          <div className="section-label">// about</div>
          <h2 className="font-display font-bold text-3xl mb-8">The person behind the results.</h2>
        </motion.div>

        <div className="grid md:grid-cols-[280px_1fr] gap-5">
          {/* Left — avatar card */}
          <motion.div
            initial={{ opacity: 0, x: -24 }}
            animate={inView ? { opacity: 1, x: 0 } : {}}
            transition={{ duration: 0.55, delay: 0.1 }}
            className="glass p-6 flex flex-col items-center text-center gap-4"
          >
            {/* Avatar */}
            <div 
  className="w-24 h-24 rounded-full overflow-hidden" 
  style={{
    border: '3px solid rgba(99,102,241,.4)',
    boxShadow: '0 0 30px rgba(99,102,241,.25)',
  }}
>
  <img 
    src={`${import.meta.env.BASE_URL || '/'}person.png`} 
    alt="Hammad Ali" 
    className="w-full h-full object-cover" 
  />
</div>

            {/* Name */}
            <div>
              <div className="font-display font-bold text-lg">{name}</div>
              <div className="text-xs text-[#475569] mt-1">{headline}</div>
            </div>

            {/* Availability */}
            <div
              className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium"
              style={{ background: availabilityMeta.bg, border: availabilityMeta.border, color: availabilityMeta.color }}
            >
              <span className="w-2 h-2 rounded-full" style={{ background: availabilityMeta.color, animation: 'availBlink 2s ease-in-out infinite' }} />
              {availabilityLabel}
            </div>

            {/* Info rows */}
            <div className="w-full flex flex-col gap-2.5 text-left mt-1">
              {info.map(({ Icon, label, value, href }) => (
                <div key={label} className="flex items-start gap-2.5">
                  <Icon size={13} className="text-[#6366F1] mt-0.5 flex-shrink-0" />
                  <div>
                    <div className="text-[10px] text-[#475569] uppercase tracking-[.6px] font-medium">{label}</div>
                    {href ? (
                      <a href={href} target="_blank" rel="noopener noreferrer"
                        className="text-xs text-[#94A3B8] hover:text-[#6366F1] transition-colors">{value}</a>
                    ) : (
                      <span className="text-xs text-[#94A3B8]">{value}</span>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </motion.div>

          {/* Right — bio + highlights */}
          <div className="flex flex-col gap-4">
            <motion.div
              initial={{ opacity: 0, x: 24 }}
              animate={inView ? { opacity: 1, x: 0 } : {}}
              transition={{ duration: 0.55, delay: 0.15 }}
              className="glass p-6"
            >
              <p className="text-sm text-[#94A3B8] leading-relaxed mb-4">{bio}</p>

              <div className="grid grid-cols-2 gap-3 mt-5">
                {[
                  { label: 'SPECIALTY',   value: 'Amazon PPC & Brand Growth',   color: '#6366F1' },
                  { label: 'EXPERIENCE',  value: '6+ Years Across Platforms',    color: '#22D3EE' },
                  { label: 'MARKETS',     value: 'US, UK & Pakistan',            color: '#C084FC' },
                  { label: 'EDUCATION',   value: 'BS Computer Science',          color: '#FB923C' },
                ].map(h => (
                  <div
                    key={h.label}
                    className="rounded-xl p-3"
                    style={{ background: `rgba(99,102,241,.06)`, border: `1px solid rgba(99,102,241,.15)` }}
                  >
                    <div className="font-mono text-[10px] mb-1" style={{ color: h.color }}>{h.label}</div>
                    <div className="text-[13px] font-medium">{h.value}</div>
                  </div>
                ))}
              </div>
            </motion.div>

            {/* Stats row */}
            <motion.div
              initial={{ opacity: 0, y: 16 }}
              animate={inView ? { opacity: 1, y: 0 } : {}}
              transition={{ duration: 0.5, delay: 0.25 }}
              className="grid grid-cols-2 md:grid-cols-4 gap-3"
            >
              {stats.map((s, index) => {
                const colors = ['#6366F1', '#22C55E', '#22D3EE', '#C084FC']
                return (
                  <div
                    key={`${s.label}-${index}`}
                    className="rounded-xl p-4 text-center"
                    style={{ background: 'rgba(255,255,255,.03)', border: '1px solid rgba(255,255,255,.07)' }}
                  >
                    <div className="font-display font-bold text-xl" style={{ color: colors[index % colors.length] }}>
                      {s.value}{s.suffix || ''}
                    </div>
                    <div className="text-[10px] text-[#475569] mt-1 uppercase tracking-[.6px] font-medium leading-tight">
                      {s.label}
                    </div>
                  </div>
                )
              })}
            </motion.div>
          </div>
        </div>
      </div>
    </section>
  )
}
