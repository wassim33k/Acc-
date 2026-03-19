import type { TeamAcc } from '~/types/acc/TeamAcc'
import type { Team } from '~/types/front/Team'
import type { TeamWithScore } from '~/types/front/Match'

export function teamAccToDTO(team: Team, tournamentId: number): TeamAcc {
  // POST
  return <TeamAcc>{
    name: team.name,
    points: team.elo_score,
  }
}

export function teamToDomain(team: TeamAcc, tournamentId: number): Team {
  return <Team>{
    id: team.id,
    name: team.name,
    elo_score: team.points,
    score: team.points,
    logo_path: '/api/v1/tournaments/' + tournamentId + '/teams/' + team.id + '/image'
  }
}
