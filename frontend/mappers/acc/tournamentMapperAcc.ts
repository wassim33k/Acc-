  import type { Tournament } from '~/types/front/Tournament'
  import type { TournamentAcc } from '~/types/acc/TournamentAcc'
  import { roundToDomain } from '~/mappers/acc/roundMapperAcc'
  import type { Team } from '~/types/front/Team'
  import type { RoundAcc } from '~/types/acc/RoundAcc'
  import type { Match, TeamWithScore } from '~/types/front/Match'
  import type { StageWithStageItems } from '~/types/bracket/StageWithStageItems'
  import { getFinalInput } from '~/types/bracket/StageItemInput'
  import { stageItemInputFinalToDomain } from '~/mappers/bracket/teamMapperBracket'
  import { RoundBracketToDomain } from '~/mappers/bracket/RoundMapperBracket'
  import type { MatchAcc } from '~/types/acc/MatchAcc'

  export function tournamentAccToDTO(tournament: Tournament): TournamentAcc {
    // POST
    return <TournamentAcc>{
      name: tournament.name,
      game: tournament.game,
      teamCount: tournament.team_count,
    }
  }

  export function tournamentToDomain(tournament: TournamentAcc): Tournament {
    // GET
    const isArchived = tournament.status?.toLowerCase() === 'Archived'

    return <Tournament>{
      id: tournament.id,
      name: tournament.name,
      game: tournament.game,
      status: isArchived ? 'Archivé' : 'En cours',
      logo_path : '/api/v1/tournaments/' + tournament.id + '/image'
    }
  }

  export function tournamentToDomainWithDetails(
    tournament: Tournament,
    teams: Team[],
    rounds: RoundAcc[],
    matches: Match[],
  ): Tournament {
    const round = rounds.sort((round1, round2) => round1.id - round2.id)[0]

    return {
      ...tournament,

      team_count: (round?.matchIds?.length || 0) * 2,

      teams: teams.map(
        (team) =>
          <TeamWithScore>{
            ...team,
            score: 0,
            elo_score: team.elo_score ?? 0,
          },
      ),

      rounds: rounds.map((roundAcc) => roundToDomain(roundAcc, matches)),
    }
  }