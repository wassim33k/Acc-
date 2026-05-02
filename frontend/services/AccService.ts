// @ts-ignore

import AbstractService from '~/services/AbstractService'
import type { Match } from "~/types/front/Match";
import type { Team } from "~/types/front/Team";
import type { Token } from "~/types/front/Token";
import type { Tournament, Status } from "~/types/front/Tournament";
import type { User } from '~/types/front/User'
import type { ApiResponse } from '~/types/bracket/common'
import { ApiError } from '~/types/exceptions/ApiError'
import { getMessageError } from '~/methods/getMessageError'
import {
  tournamentAccToDTO,
  tournamentToDomain,
  tournamentToDomainWithDetails,
} from '~/mappers/acc/tournamentMapperAcc'
import type { TournamentAcc } from '~/types/acc/TournamentAcc'

import { TokenAccToDomain } from '~/mappers/acc/TokenMapperAcc'
import type { TokenResponseAcc } from '~/types/acc/TokenResponceAcc'
import type { RoundAcc } from '~/types/acc/RoundAcc'
import type { TeamAcc } from '~/types/acc/TeamAcc'
import { teamAccToDTO, teamToDomain } from '~/mappers/acc/teamMapperAcc'

import {
  tournamentBracketToDTO,
  tournamentToDomainWithStage,
} from '~/mappers/bracket/tournamentMapperBracket'
import { roundAccToDTO, roundToDomain } from '~/mappers/acc/roundMapperAcc'
import type { MatchAcc } from '~/types/acc/MatchAcc'
import { matchToDomain } from '~/mappers/acc/matchMapperAcc'

import {
  teamBracketToDomain,
  teamBracketToDTO,
} from '~/mappers/bracket/teamMapperBracket'



export class AccService extends AbstractService {
  override login = (user: User): Promise<Token> =>
    $fetch<TokenResponseAcc>('/api/v1/auth/login', {
      method: 'POST',
      body: {
        email: user.email,
        password: user.password,
      },
    })
      .catch((error: unknown) => {
        const statusCode =
          typeof error === 'object' && error !== null && 'statusCode' in error
            ? (error as any).statusCode
            : undefined

        throw new ApiError(
          getMessageError(
            error,
            statusCode === 401
              ? 'Email ou mot de passe incorrect'
              : "Erreur lors de l'authentification de l'utilisateur",
          ),
        )
      })
      .then(TokenAccToDomain)
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(
            error,
            "Erreur lors du traitement du token d'authentification",
          ),
        )
      })

  formImage(image: File): FormData {
    const formData = new FormData()
    formData.append('file', image)
    return formData
  }

  override getAllTournaments = (): Promise<Tournament[]> =>
    $fetch<ApiResponse<TournamentAcc[]>>('/api/v1/tournaments', {
      method: 'GET',
    })
      .then((tournaments): Tournament[] =>
        tournaments.data.map((tournament) => tournamentToDomain(tournament)),
      )

      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la récupération des tournois'),
        )
      })

  override getAllTournamentsWithMatches = async (): Promise<Tournament[]> => {
    try {
      const tournaments = await this.getAllTournaments()

      return await Promise.all(
        tournaments.map(async (tournament) => {
          const [teams, rounds, matches] = await Promise.all([
            this.getAllTeam(tournament.id!),
            this.getAllRounds(tournament.id!),
            this.getAllMatches(tournament.id!),
          ])

          return tournamentToDomainWithDetails(
            tournament,
            teams,
            rounds,
            matches,
          )
        }),
      )
    } catch (error: unknown) {
      throw new ApiError(
        getMessageError(
          error,
          'Erreur lors de la récupération des tournois avec matchs',
        ),
      )
    }
  }

  getTournamentById = (tournamentId: number): Promise<Tournament> =>
    $fetch<ApiResponse<TournamentAcc>>(`/api/v1/tournaments/${tournamentId}`, {
      method: 'GET',
    })
      .then((response): Tournament => tournamentToDomain(response.data))
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la récupération du tournoi'),
        )
      })

  override getTournamentByIdWithMatches = (
    tournamentId: number,
  ): Promise<Tournament> =>
    this.getTournamentById(tournamentId)
      .then(async (tournament: Tournament) =>
        tournamentToDomainWithDetails(
          tournament,
          await this.getAllTeam(tournament.id!),
          await this.getAllRounds(tournament.id!),
          await this.getAllMatches(tournament.id!),
        ),
      )
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(
            error,
            'Erreur lors de la récupération du tournoi avec matchs',
          ),
        )
      })

    postImageTournament = (
        image: File,
        tournamentId: number,
      ): Promise<Tournament> =>
        $fetch<ApiResponse<TournamentAcc>>(
          `/api/v1/tournaments/${tournamentId}/image`,
          {
            method: 'POST',
            body: this.formImage(image),
          },
        )
          .catch((error) => {
            throw new ApiError(
              getMessageError(
                error,
                "Erreur lors de l'upload de l'image du tournoi",
              ),
            )
          })
          .then((tournament) => tournamentToDomain(tournament.data))
          .catch((error) => {
            throw new ApiError(
              getMessageError(error, 'Erreur lors de la récupération du tournoi'),
            )
          })

  override postTournament = ({
    image,
    ...tournament
  }: Tournament): Promise<Tournament> =>
    $fetch<ApiResponse<TournamentAcc>>(`/api/v1/tournaments`, {
      method: 'POST',
      body: tournamentAccToDTO(tournament),
    })
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la création du tournoi'),
        )
      })
      .then(
        (response): Tournament =>
          (tournament = <Tournament>{
            ...tournamentToDomain(response.data),
            team_count: tournament.team_count,
          }),
      )
      .then((tournament) =>
        image instanceof File ? this.postImageTournament(image, tournament.id!) : tournament,
      )
      .then(() => tournament)

  override deleteTournament = (tournamentId: number): Promise<void> =>
    this.getTournamentById(tournamentId)
      .then((tournament) => {
        if (tournament.status === 'Archivé')
          throw new ApiError('Le tournois est archivé et ne peut être supprimé')
      })
      //suppress tournament
      .then(() =>
        $fetch<void>(`/api/v1/tournaments/${tournamentId}`, {
          method: 'DELETE',
        }),
      )
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la suppression du tournoi'),
        )
      })

  override archivedTournament = async (
    tournamentId: number,
    status: Status,
  ): Promise<void> => {
    const tournament = await this.getTournamentById(tournamentId)

    await $fetch<void>(`/api/v1/tournaments/${tournamentId}`, {
      method: 'PUT',
      body: {
        name: tournament.name,
        game: tournament.game,
        status: status === 'En cours' ? 'In Progress' : 'Completed',
      },
    }).catch((error: unknown) => {
      throw new ApiError(getMessageError(error, 'Erreur de statut'))
    })
  }

  // LEADERBOARD
  override getAllTeams = (): Promise<Team[]> =>
    this.getAllTournamentsWithMatches()
      .then((tournaments) =>
        Promise.all(
          tournaments.map((tournament) => this.getAllTeam(tournament.id!)),
        ),
      )
      .then((teams) => teams.flat())
      .then((teams) =>
        Array.from(new Map(teams.map((team) => [team.name, team])).values()),
      )

  override getAllTeam(tournamentId: number): Promise<Team[]> {
    return $fetch<ApiResponse<TeamAcc[]>>(
      `/api/v1/tournaments/${tournamentId}/teams`,
      {
        method: 'GET',
      },
    )
      .then((teams) => teams.data)
      .then((teams: TeamAcc[]) => teams.map((team) => teamToDomain(team, tournamentId)))
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la récupération des teams'),
        )
      })
  }

  async getAllMatches(tournamentId: number): Promise<Match[]> {
    const teams = await this.getAllTeam(tournamentId)

    return $fetch<ApiResponse<MatchAcc[]>>(
      `/api/v1/tournaments/${tournamentId}/matches`,
      {
        method: 'GET',
      },
    )
      .then((matches) => matches.data)
      .then((matches: MatchAcc[]) =>
        matches.map((match) => matchToDomain(match, teams)),
      )
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la récupération des matchs'),
        )
      })
  }

   postImageTeam = async (tournamentId: number, teamId: number, image: File): Promise<Team> => {
      try {
        const response = await $fetch<any>(
          `/api/v1/tournaments/${tournamentId}/teams/${teamId}/image`,
          {
            method: 'POST',
            body: this.formImage(image),
          }
        )
        return teamToDomain(response.data || response, tournamentId)
      } catch (error) {
        throw new ApiError("Erreur lors de l'upload de l'image")
      }
    }


  override postTeam = async (team: Team, tournamentId: number): Promise<Team> => {
    try {
      const { image, ...teamData } = team

      // 1. On crée l'équipe d'abord
      const response = await $fetch<ApiResponse<TeamAcc>>(`/api/v1/tournaments/${tournamentId}/teams`, {
        method: 'POST',
        body: teamAccToDTO(teamData, tournamentId),
      })

      // 2. On transforme le résultat de l'API en objet "Domain"
      // TRÈS IMPORTANT : Vérifie que response.data contient bien l'ID généré par la DB
      const newTeam = teamToDomain(response.data, tournamentId)

      // 3. Si on a une image ET un ID valide, on l'envoie
      if (image instanceof File && newTeam.id) {
        return await this.postImageTeam(tournamentId, newTeam.id, image)
      }

      return newTeam
    } catch (error) {
      throw new ApiError(getMessageError(error, "Erreur lors de la création de l'équipe"))
    }
  }

  override putTeam = async (team: Team, tournamentId: number): Promise<Team> => {
    try {
      const { image, ...teamData } = team
            const response = await $fetch<ApiResponse<TeamAcc>>(
        `/api/v1/tournaments/${tournamentId}/teams/${team.id}`,
        {
          method: 'PUT',
          body: teamAccToDTO(teamData, tournamentId),
        }
      )

      const updatedTeam = teamToDomain(response.data, tournamentId)

      if (image instanceof File) {
        return await this.postImageTeam(tournamentId, updatedTeam.id!, image)
      }

      return updatedTeam
    } catch (error) {
      throw new ApiError(getMessageError(error, "Erreur lors de la modification de l'équipe"))
    }
  }


  override deleteTeamWithNoInput(
    team: Team,
    tournamentId: number,
  ): Promise<void> {
    return this.deleteTeam(tournamentId, team.id!)
  }

  override deleteTeam = (tournamentId: number, teamId: number): Promise<void> =>
    $fetch<void>(`/api/v1/tournaments/${tournamentId}/teams/${teamId}`, {
      method: 'DELETE',
    }).catch((error: unknown) => {
      throw new ApiError(getMessageError(error, 'Methode'))
    })

  getAllRounds(tournamentId: number): Promise<RoundAcc[]> {
    return $fetch<ApiResponse<RoundAcc[]>>(
      `/api/v1/tournaments/${tournamentId}/rounds`,
      {
        method: 'GET',
      },
    )
      .then((rounds) => rounds.data)
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la récupération des rounds'),
        )
      })
  }

  override saveMatch = (match: Match, tournamentId: number): Promise<void> => {
    const req1 = $fetch<void>(
      `/api/v1/tournaments/${tournamentId}/matches/${match.id}/point`,
      {
        method: 'PUT',
        body: {
          teamId: match.team_one?.id,
          teamPoint: match.team_one?.score,
        },
      },
    )

    const req2 = $fetch<void>(
      `/api/v1/tournaments/${tournamentId}/matches/${match.id}/point`,
      {
        method: 'PUT',
        body: {
          teamId: match.team_two?.id,
          teamPoint: match.team_two?.score,
        },
      },
    )

    return Promise.all([req1, req2])
      .then(() => {})
      .catch((error: unknown) => {
        throw new ApiError(
          getMessageError(error, 'Erreur lors de la sauvegarde du match'),
        )
      })
  }
}


